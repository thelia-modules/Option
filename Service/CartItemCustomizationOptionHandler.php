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

use Option\Enum\OptionInputType;
use Option\Event\OptionInputValidationEvent;
use Option\Model\OptionProduct;
use Option\Model\OptionProductQuery;
use Option\Service\Front\OptionAnswer;
use Option\Service\Front\OptionCartItemService;
use Option\Service\Front\SelectedOptionsStore;
use Option\Service\Front\UnpaidOrderOfCart;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Model\CartItem;
use Thelia\Model\Lang;
use Thelia\Model\ProductQuery;

class CartItemCustomizationOptionHandler
{
    public function __construct(
        protected EventDispatcherInterface $dispatcher,
        protected OptionCartItemService $optionCartItemService,
        protected SelectedOptionsStore $selectedOptions,
        protected RequestStack $requestStack,
        protected UnpaidOrderOfCart $unpaidOrder,
    ) {
    }

    /**
     * Attaches to a cart line the options the visitor picked on the product page.
     *
     * The selection comes from the add-to-cart form, submitted in this very request. An
     * option the product does not carry is refused by the query, not by a guard: even a
     * hand-forged payload cannot attach an option the merchant never offered.
     *
     * @throws PropelException
     */
    public function updateCustomizationOptionOnCartItem(CartItem $cartItem): void
    {
        $selected = $this->selectedOptions->forProduct($cartItem->getProductId());

        if ([] === $selected) {
            return;
        }

        $optionProducts = OptionProductQuery::create()
            ->filterById(array_keys($selected), Criteria::IN)
            ->useProductAvailableOptionQuery()
                ->filterByProductId($cartItem->getProductId())
            ->endUse()
            ->find();

        $attached = [];

        /** @var OptionProduct $optionProduct */
        foreach ($optionProducts as $optionProduct) {
            $value = $selected[(int) $optionProduct->getId()] ?? null;

            if (null === $value) {
                continue;
            }

            // A ticked box carries no data of its own, only the fact that it was ticked.
            // Any other option carries what the visitor answered, which is what ends up in
            // option_cart_item_order_product.customization_data.
            $customization = OptionAnswer::toRow($optionProduct, $value, $this->currentLocale());

            // Dispatched either way, so a module extending an option with its own data
            // keeps its hook, and can add to what the visitor typed.
            $extendEvent = (new OptionInputValidationEvent())
                ->setOptionId((int) $optionProduct->getId())
                ->setOptionCustomizationFormData($customization)
                ->setCartItem($cartItem);

            $this->dispatcher->dispatch($extendEvent, OptionInputValidationEvent::CUSTOMIZATION_OPTION_INPUT_EXTEND);

            $customization = $extendEvent->getOptionCustomizationFormData();

            // What a module adds to a ticked box must not make it read as a text.
            if (OptionInputType::Checkbox === $optionProduct->resolveInputType() && [] !== $customization) {
                $customization['type'] ??= OptionInputType::Checkbox->value;
            }

            $source = ProductQuery::create()->findPk($optionProduct->getProductId())?->setLocale($this->currentLocale());
            $customization[OptionAnswer::OPTION_TITLE] = (string) ($source?->getTitle() ?: $source?->getRef());

            $this->optionCartItemService->persistCartItemCustomizationData(
                $cartItem,
                $optionProduct,
                $customization,
                $value,
            );

            $attached[] = $optionProduct;
        }

        if ([] === $attached) {
            return;
        }

        $this->unpaidOrder->forget((int) $cartItem->getCartId());
        $this->optionCartItemService->handleCartItemOptionPrice($cartItem);
    }

    /**
     * The language the title of a chosen answer is kept in.
     */
    private function currentLocale(): string
    {
        $request = $this->requestStack->getCurrentRequest();
        $session = $request?->hasSession() ? $request->getSession() : null;

        return ($session instanceof Session ? $session->getLang()?->getLocale() : null) ?? Lang::getDefaultLanguage()->getLocale();
    }
}
