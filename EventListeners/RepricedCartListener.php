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

use Option\Service\Front\OptionCartItemService;
use Propel\Runtime\Exception\PropelException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Thelia\Core\Event\Cart\CartEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Model\CartQuery;

/**
 * Brings the amount kept with each option in percent in line with a cart the core has just
 * priced again: the cart lists these amounts under the line.
 *
 * Registered with CartLineOptionSupplement: on an older core the line has lost its options
 * at that point.
 */
final readonly class RepricedCartListener implements EventSubscriberInterface
{
    public function __construct(
        private OptionCartItemService $optionCartItemService,
        private RequestStack $requestStack,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            // Under CartProductVisibilitySubscriber (100), which prices the lines at the sign-in.
            TheliaEvents::CUSTOMER_LOGIN => ['refreshAtSignIn', 90],
            TheliaEvents::CART_LINES_REPRICED => ['refresh', 32],
        ];
    }

    /**
     * @throws PropelException
     */
    public function refreshAtSignIn(): void
    {
        $request = $this->requestStack->getMainRequest();
        $session = $request?->hasSession() ? $request->getSession() : null;
        $cartId = $session instanceof Session ? $session->get(Session::SESSION_CART_ID_NAME) : null;
        $cart = null === $cartId ? null : CartQuery::create()->findPk($cartId);

        if (null !== $cart) {
            $this->optionCartItemService->reconcileCart($cart);
        }
    }

    /**
     * @throws PropelException
     */
    public function refresh(CartEvent $event): void
    {
        $this->optionCartItemService->reconcileCart($event->getCart());
    }
}
