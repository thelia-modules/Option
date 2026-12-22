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

namespace Option\EventListeners;

use Option\Service\Front\OptionSelectionValidator;
use Option\Service\Front\RemovedLineOptions;
use Option\Service\Front\SelectedOptionsStore;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Thelia\Core\Event\Cart\CartEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Domain\Cart\Exception\InvalidCartException;
use Thelia\Model\CartItemQuery;

/**
 * Refuses a product whose options are not answered as the merchant asks, whatever puts it
 * in the cart: the product page, the front API, an order by reference, a module.
 */
final readonly class CartOptionGuardListener implements EventSubscriberInterface
{
    public function __construct(
        private OptionSelectionValidator $validator,
        private SelectedOptionsStore $selectedOptions,
        private RemovedLineOptions $removedLineOptions,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            // Above Thelia\Action\Cart::addItem (128): nothing is written when it refuses.
            TheliaEvents::CART_ADDITEM => ['refuseInvalidOptions', 140],
            // Above Thelia\Action\Cart::deleteItem (128): the line is still there to be read.
            TheliaEvents::CART_DELETEITEM => ['rememberOptions', 140],
        ];
    }

    /**
     * @throws InvalidCartException
     */
    public function refuseInvalidOptions(CartEvent $event): void
    {
        // A gift is placed by the shop: there is nobody to answer.
        if (method_exists($event, 'isOfferedByAPromotion') && $event->isOfferedByAPromotion()) {
            return;
        }

        $productId = (int) $event->getProductId();
        $errors = $this->validator->errorsFor($productId, $this->selectedOptions->forProduct($productId));

        if ([] !== $errors) {
            throw new InvalidCartException(implode(' ', $errors));
        }
    }

    public function rememberOptions(CartEvent $event): void
    {
        $cartItem = CartItemQuery::create()
            ->filterByCartId($event->getCart()->getId())
            ->findOneById((int) $event->getCartItemId());

        if (null !== $cartItem) {
            $this->removedLineOptions->remember($cartItem);
        }
    }
}
