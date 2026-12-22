<?php

declare(strict_types=1);

namespace Option\EventListeners;

use Option\Service\Front\CartOptionRows;
use Option\Service\Front\OptionCartItemService;
use Propel\Runtime\Exception\PropelException;
use Propel\Runtime\Propel;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Thelia\Core\Event\Cart\CartItemDuplicationItem;
use Thelia\Core\Event\TheliaEvents;

class DuplicateCartItemListener implements EventSubscriberInterface
{
    public function __construct(
        private OptionCartItemService $optionCartItemService,
        private CartOptionRows $cartOptionRows,
    ) {
    }

    /**
     * @throws PropelException
     */
    public function duplicateOrderProductData(CartItemDuplicationItem $event): void
    {
        Propel::disableInstancePooling();
        $options = $this->cartOptionRows->ofCartItem((int) $event->getOldItem()->getId());

        if ([] === $options) {
            return;
        }

        foreach ($options as $option) {
            $option
                ->setCartItemOptionId($event->getNewItem()->getId())
                ->save();
        }

        // Thelia\Model\Cart::duplicate() creates the new line at the catalog price, so
        // the options are missing from it until they are added back here.
        // Their amounts are in the currency of the cart they come from.
        $this->optionCartItemService->reconcileCartItemPrice(
            $event->getNewItem(),
            refreshOptions: (int) $event->getOldItem()->getCart()->getCurrencyId() !== (int) $event->getNewItem()->getCart()->getCurrencyId(),
        );
    }

    public static function getSubscribedEvents(): array
    {
        return array(
            TheliaEvents::CART_ITEM_DUPLICATE => ['duplicateOrderProductData', 64]
        );
    }
}
