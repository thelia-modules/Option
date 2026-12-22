<?php

declare(strict_types=1);

namespace Option\Service\Front;

use Option\Enum\OptionInputType;
use Option\Enum\OptionPriceType;
use Option\Event\OptionUpdatePriceEvent;
use Option\Model\OptionCartItemOrderProduct;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Model\OptionFileQuery;
use Option\Model\OptionProduct;
use Option\Model\ProductAvailableOptionQuery;
use Option\Service\HostLinePricer;
use Option\Service\HostPrice;
use Option\Service\OptionLineResolver;
use Option\Service\OptionPricer;
use Option\Service\OptionService;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Thelia\Domain\Taxation\TaxEngine\TaxEngine;
use Thelia\Model\Cart;
use Thelia\Model\CartItem;
use Thelia\Model\CartItemQuery;
use Thelia\Model\Currency;

class OptionCartItemService
{
    /**
     * Amounts map DECIMAL(16,6) columns: below that, two prices are the same price.
     */
    private const PRICE_EPSILON = 0.0000005;

    protected ?Request $request;

    public function __construct(
        protected EventDispatcherInterface $dispatcher,
        protected OptionService $optionService,
        protected TaxEngine $taxEngine,
        RequestStack $request,
        protected OptionPricer $optionPricer,
        protected HostLinePricer $hostLinePricer,
        protected OptionLineResolver $optionLineResolver,
        protected CartOptionRows $cartOptionRows,
    ) {
        $this->request = $request->getCurrentRequest();
    }

    /**
     * Brings a cart line's price back in line with the options attached to it.
     *
     * option_cart_item_order_product is the only source of truth for what an option
     * costs; cart_item.price merely carries the sum, because the cart total is built
     * from that column alone (Thelia\Model\Cart::getTaxedAmount) and no extension point
     * lets a module add to it — which is also what the postage thresholds, the coupons
     * and the cart API resource read.
     *
     * The core resets the line to the catalog price whenever it refreshes the cart
     * (Thelia\Action\Cart::refreshCartItemPrices, reached from a currency change, a cart
     * restored from its cookie, and every add or quantity change while a reserved
     * operation runs), and says nothing about it. So the line price is computed here in
     * the absolute — catalog price plus the options on record — never incremented: a
     * line already at that figure is left untouched, which makes the pass idempotent
     * whatever calls it, and however many times.
     *
     * The price without options is the one the core settles for this customer, with the
     * price of their group, their price list or a reserved operation when there is one
     * (HostLinePricer): an option is added to it, it never replaces it.
     *
     * @param bool $refreshOptions prices the options again as well, for a cart in another currency
     *
     * @throws PropelException
     */
    public function reconcileCartItemPrice(CartItem $cartItem, bool $refreshOptions = false): void
    {
        $cart = $cartItem->getCart();

        $this->alignPrice($cartItem, $this->hostLinePricer->forCart($cart)[(int) $cartItem->getId()] ?? null, $refreshOptions);
    }

    /**
     * The same for every line of a cart that carries options. The others are the core's
     * alone.
     *
     * @param bool $refreshOptions prices the options again as well, for a cart that changed currency
     *
     * @throws PropelException
     */
    public function reconcileCart(Cart $cart, bool $refreshOptions = false): void
    {
        // Queried, never read through $cart->getCartItems(): that would load the lines into
        // the collection the Cart object caches, before the promotions (CART_ADDITEM, 10)
        // add their offered lines, and whatever reads that collection next — the order
        // being built from this very cart — would miss them.
        // An offered line belongs to the promotion that placed it and carries no option.
        $cartItems = CartItemQuery::create()
            ->filterByCartId($cart->getId())
            ->filterByIsOffered(0)
            ->find();

        $linesWithOptions = OptionCartItemOrderProductQuery::create()
            ->filterByCartItemOptionId($cartItems->getPrimaryKeys(), Criteria::IN)
            ->select(['CartItemOptionId'])
            ->distinct()
            ->find()
            ->getData();

        if ([] === $linesWithOptions) {
            return;
        }

        $linesWithOptions = array_map(intval(...), $linesWithOptions);
        $hostPrices = $this->hostLinePricer->forCart($cart);

        foreach ($cartItems as $cartItem) {
            $cartItemId = (int) $cartItem->getId();

            if (\in_array($cartItemId, $linesWithOptions, true)) {
                $this->alignPrice($cartItem, $hostPrices[$cartItemId] ?? null, $refreshOptions);
            }
        }
    }

    /**
     * @throws PropelException
     */
    private function alignPrice(CartItem $cartItem, ?HostPrice $hostPrice, bool $refreshOptions = false): void
    {
        // Nothing may price this line again (the line of a quote), or nothing can.
        if (null === $hostPrice) {
            return;
        }

        $this->refreshOptionAmounts($cartItem, $hostPrice, $refreshOptions);

        $supplement = $this->optionSupplement($cartItem);
        $price = round($hostPrice->price + $supplement, 6);
        $promoPrice = null === $hostPrice->promoPrice
            // Unknown on a core that does not settle it in one place: it moves with the price.
            ? round((float) $cartItem->getPromoPrice() + $price - (float) $cartItem->getPrice(), 6)
            : round($hostPrice->promoPrice + $supplement, 6);

        if (abs($price - (float) $cartItem->getPrice()) < self::PRICE_EPSILON
            && abs($promoPrice - (float) $cartItem->getPromoPrice()) < self::PRICE_EPSILON) {
            return;
        }

        $cartItem
            ->setPrice((string) $price)
            ->setPromoPrice((string) $promoPrice)
            ->save();
    }

    /**
     * Before an order splits a line in two, the product and its options: a line the core priced
     * again with nobody to hear of it (the front API) still keeps the surcharges in percent of
     * the former price. They are written again only when they add up to the price of the line.
     *
     * @throws PropelException
     */
    public function settleShares(int $cartItemId): void
    {
        $cartItem = CartItemQuery::create()->findPk($cartItemId);
        $optionLines = $this->cartOptionRows->ofCartItem($cartItemId);
        $shares = [];

        foreach ($optionLines as $optionLine) {
            $option = $this->optionLineResolver->resolve($optionLine)?->optionProduct;

            if (null !== $option && OptionPriceType::Percent === $option->resolvePriceType()) {
                $shares[] = [$optionLine, $option];
            }
        }

        $hostPrice = null === $cartItem || [] === $shares ? null : $this->hostLinePricer->forCart($cartItem->getCart())[$cartItemId] ?? null;

        if (null === $hostPrice) {
            return;
        }

        foreach ($shares as [$optionLine, $option]) {
            $this->setAmounts($optionLine, $cartItem, $option, OptionAnswer::currentFromRow($optionLine, $option), $hostPrice);
        }

        $supplement = array_sum(array_map(static fn (OptionCartItemOrderProduct $optionLine): float => (float) $optionLine->getPrice(), $optionLines));

        if (abs($hostPrice->price + $supplement - (float) $cartItem->getPrice()) >= self::PRICE_EPSILON) {
            // The line was charged at another price than the one of today: so were its options.
            foreach ($shares as [$optionLine]) {
                $optionLine->reload();
            }

            return;
        }

        foreach ($shares as [$optionLine]) {
            $optionLine->save();
        }
    }

    /**
     * An amount stays the one the customer was shown when they picked the option. A share of
     * the price of the product follows that price, and every amount follows the currency.
     *
     * @throws PropelException
     */
    private function refreshOptionAmounts(CartItem $cartItem, HostPrice $hostPrice, bool $refreshAll): void
    {
        foreach ($this->cartOptionRows->ofCartItem((int) $cartItem->getId()) as $optionLine) {
            $option = $this->optionLineResolver->resolve($optionLine)?->optionProduct;

            if (null === $option || (!$refreshAll && OptionPriceType::Percent !== $option->resolvePriceType())) {
                continue;
            }

            $this->setAmounts($optionLine, $cartItem, $option, OptionAnswer::currentFromRow($optionLine, $option), $hostPrice);
            $optionLine->save();
        }
    }

    /**
     * @throws PropelException
     */
    private function setAmounts(OptionCartItemOrderProduct $optionLine, CartItem $cartItem, OptionProduct $option, true|string|null $value, ?HostPrice $hostPrice): void
    {
        $surcharge = $this->optionPricer->surchargeOnLine(
            $option,
            $value,
            // The cart's currency, not the visitor's: the line it hangs under is priced in it.
            $cartItem->getCart()->getCurrency() ?? Currency::getDefaultCurrency(),
            $hostPrice?->charged() ?? 0.0,
            $cartItem->getProduct(),
        );

        $optionLine
            ->setPrice((string) $surcharge['untaxed'])
            ->setTaxedPrice((string) $surcharge['taxed']);
    }

    /**
     * @throws PropelException
     */
    public function handleCartItemOptionPrice(CartItem $cartItem): void
    {
        $supplement = $this->optionSupplement($cartItem);

        $event = new OptionUpdatePriceEvent();
        $event
            ->setCartItem($cartItem)
            ->setTotalCustoms([
                'totalCustomizationPrice' => $supplement,
                'totalCustomizationPromoPrice' => $supplement,
            ]);

        $this->dispatcher->dispatch($event, OptionUpdatePriceEvent::OPTION_UPDATE_PRICE);

        $this->reconcileCartItemPrice($cartItem);
    }

    /**
     * What the options attached to this line add to its untaxed unit price.
     *
     * Read off the rows, not recomputed from the option catalog: the amount was frozen
     * when the visitor picked the option, and that is the amount the order lines are
     * built from in OptionOrderProductService.
     *
     * @throws PropelException
     */
    public function optionSupplement(CartItem $cartItem): float
    {
        $total = 0.0;

        /** @var OptionCartItemOrderProduct $optionLine */
        foreach (OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($cartItem->getId())->find() as $optionLine) {
            $total += (float) $optionLine->getPrice();
        }

        return $total;
    }

    /**
     * @param array<string, mixed>  $formData what the row keeps
     * @param true|string|null      $value    the answer it is priced for, see OptionAnswer
     *
     * @throws PropelException
     */
    public function persistCartItemCustomizationData(CartItem $cartItem, OptionProduct $optionProduct, array $formData, true|string|null $value = null): void
    {
        $productAvailableOption = ProductAvailableOptionQuery::create()
            ->filterByProductId($cartItem->getProductId())
            ->filterByOptionId($optionProduct->getId())
            ->findOne();

        if (null === $productAvailableOption) {
            return;
        }

        $optionCartItem = new OptionCartItemOrderProduct();

        foreach ($this->cartOptionRows->ofCartItem((int) $cartItem->getId()) as $row) {
            if ((int) $row->getProductAvailableOptionId() === (int) $productAvailableOption->getId()) {
                $optionCartItem = $row;
            }
        }

        $optionCartItem
            ->setCartItemOptionId($cartItem->getId())
            ->setProductAvailableOptionId($productAvailableOption->getId());

        $fields = ['optionId', 'optionCode', 'error_message', 'success_url', 'error_url'];

        $customization = array_filter($formData, function ($key) use ($fields) {
            return !in_array($key, $fields);
        }, ARRAY_FILTER_USE_KEY);

        $hostPrice = OptionPriceType::Percent === $optionProduct->resolvePriceType()
            ? $this->hostLinePricer->forCart($cartItem->getCart())[(int) $cartItem->getId()] ?? null
            : null;

        $this->setAmounts($optionCartItem, $cartItem, $optionProduct, $value, $hostPrice);

        $file = OptionInputType::File === $optionProduct->resolveInputType() && \is_string($value)
            ? OptionFileQuery::create()->filterByOptionId($optionProduct->getId())->findOneByToken($value)
            : null;

        $optionCartItem
            ->setOptionFileId($file?->getId())
            ->setCustomizationData(json_encode($customization))
            ->setQuantity((string) $cartItem->getQuantity())
            ->save();
    }
}
