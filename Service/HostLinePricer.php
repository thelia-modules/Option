<?php

declare(strict_types=1);

/*
 * This file is part of the Thelia package.
 * http://www.thelia.net
 *
 * (c) OpenStudio <info@thelia.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Option\Service;

use Propel\Runtime\Exception\PropelException;
use Thelia\Domain\Cart\Service\CartLinePricer;
use Thelia\Model\Cart;
use Thelia\Model\CartItem;
use Thelia\Model\CartItemQuery;
use Thelia\Model\Currency;
use Thelia\Model\Customer;
use Thelia\Model\ProductSaleElements;

/**
 * What the shop charges for a line before its options.
 *
 * A core that settles the lines in one place (CartLinePricer: customer groups, price
 * lists and their tiers, bundles, subscription plans, reserved operations) is asked. An
 * older one is priced as Thelia\Action\Cart does it there: the catalog price, less the
 * discount of the customer.
 */
final readonly class HostLinePricer
{
    public function __construct(
        private ?CartLinePricer $cartLinePricer = null,
    ) {
    }

    /**
     * @return array<int, HostPrice> by line id, without the lines nothing may price again
     *
     * @throws PropelException
     */
    public function forCart(Cart $cart): array
    {
        if (method_exists($cart, 'getOrderApprovalRequestId') && null !== $cart->getOrderApprovalRequestId()) {
            return [];
        }

        $lines = CartItemQuery::create()
            ->filterByCartId($cart->getId())
            ->filterByIsOffered(0)
            ->find();

        $currency = $cart->getCurrency() ?? Currency::getDefaultCurrency();
        $customer = null === $cart->getCustomerId() ? null : $cart->getCustomer();
        $copies = [];

        // Copies: the pricer writes on the lines it is given. All of them at once, since the
        // tier of a price list counts every line of the same sale element.
        foreach ($lines as $line) {
            $copies[(int) $line->getId()] = $line->copy();
        }

        return $this->price($copies, $currency, $customer);
    }

    /**
     * @throws PropelException
     */
    public function forSaleElement(ProductSaleElements $saleElement, float $quantity, Currency $currency, ?Customer $customer): ?HostPrice
    {
        $line = (new CartItem())
            ->setProductId($saleElement->getProductId())
            ->setProductSaleElementsId($saleElement->getId());
        $line->setQuantity($quantity > 0 ? $quantity : 1);

        return $this->price([$line], $currency, $customer)[0] ?? null;
    }

    /**
     * @param array<int, CartItem> $lines unsaved lines
     *
     * @return array<int, HostPrice> under the keys of the lines
     *
     * @throws PropelException
     */
    private function price(array $lines, Currency $currency, ?Customer $customer): array
    {
        $prices = [];

        if (null !== $this->cartLinePricer) {
            $priced = $this->cartLinePricer->price($lines, $currency, $customer);

            foreach ($lines as $key => $line) {
                if (\in_array($line, $priced, true)) {
                    $prices[$key] = new HostPrice((float) $line->getPrice(), (float) $line->getPromoPrice(), 1 === (int) $line->getPromo());
                }
            }

            return $prices;
        }

        $discount = null !== $customer && $customer->getDiscount() > 0 ? (float) $customer->getDiscount() : 0.0;

        foreach ($lines as $key => $line) {
            $saleElement = $line->getProductSaleElements();

            if (null === $saleElement) {
                continue;
            }

            try {
                $catalogPrices = $saleElement->getPricesByCurrency($currency, $discount);
            } catch (\RuntimeException) {
                // No price for this currency: the core cannot price the line either.
                continue;
            }

            $prices[$key] = new HostPrice((float) $catalogPrices->getPrice(), null, false);
        }

        return $prices;
    }
}
