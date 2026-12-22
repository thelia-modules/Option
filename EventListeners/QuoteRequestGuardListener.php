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

use Option\Model\OptionCartItemOrderProductQuery;
use Option\Option;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Domain\Quote\Enum\QuoteState;
use Thelia\Domain\Quote\Exception\QuoteRequestRefusedException;
use Thelia\Model\Cart;
use Thelia\Model\CartItemQuery;
use Thelia\Model\CartQuery;
use Thelia\Model\Event\QuoteEvent;
use Thelia\Model\Quote;

/**
 * Refuses the request for a quote of a cart that holds options.
 *
 * A line of a quote keeps a product, a quantity and a price: the answers would be lost, and the
 * cart made from the quote would sell the product without them. The core raises nothing before it
 * writes the quote, so the request is stopped when its row is about to be inserted. Nothing is
 * left of it: the core rolls the whole request back.
 *
 * Registered by Option::configureServices() on a core that has quotes (3.5).
 */
final readonly class QuoteRequestGuardListener implements EventSubscriberInterface
{
    public function __construct(
        private RequestStack $requestStack,
        private TranslatorInterface $translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return ['propel.pre.insert.quote' => 'refuseACartWithOptions'];
    }

    /**
     * @throws QuoteRequestRefusedException
     * @throws PropelException
     */
    public function refuseACartWithOptions(QuoteEvent $event): void
    {
        $quote = $event->getModel();

        // A quote the merchant writes is made from no cart.
        if (!$quote instanceof Quote || QuoteState::Requested->value !== $quote->getState()) {
            return;
        }

        $request = $this->requestStack->getCurrentRequest();
        $cart = null === $request ? null : $this->cartOf($request);

        if (null === $cart || (int) $cart->getCustomerId() !== (int) $quote->getCustomerId()) {
            return;
        }

        $cartItemIds = CartItemQuery::create()->filterByCartId($cart->getId())->select(['Id'])->find()->getData();
        $withOptions = [] === $cartItemIds ? [] : OptionCartItemOrderProductQuery::create()
            ->filterByCartItemOptionId($cartItemIds, Criteria::IN)
            ->select(['CartItemOptionId'])
            ->distinct()
            ->find()
            ->getData();

        if ([] === $withOptions) {
            return;
        }

        // The refusal of the core carries a message of its own, about products no longer sold.
        if ($request->hasSession() && $request->getSession() instanceof Session) {
            $request->getSession()->getFlashBag()->add('error', $this->translator->trans(
                'A quote cannot hold the options of a product. Take the options, or the products that have some, out of your cart to ask for a quote.',
                [],
                Option::DOMAIN_NAME,
            ));
        }

        throw QuoteRequestRefusedException::invalidLines(array_map(intval(...), $withOptions));
    }

    /**
     * The cart an API client names in its request, else the one of the session.
     */
    private function cartOf(Request $request): ?Cart
    {
        // Whatever its content type says: the core reads the body as JSON without looking at it.
        $body = json_decode($request->getContent(), true);
        $cartId = \is_array($body) ? $body['cartId'] ?? null : null;
        $cartId ??= $request->hasSession() ? $request->getSession()->get(Session::SESSION_CART_ID_NAME) : null;

        return is_numeric($cartId) ? CartQuery::create()->findPk((int) $cartId) : null;
    }
}
