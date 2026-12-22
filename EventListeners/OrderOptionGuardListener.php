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

use Option\Exception\OptionAnswersRefusedException;
use Option\Option;
use Option\Service\Front\CartItemOptionsEditor;
use Option\Service\Front\CartOptionRows;
use Option\Service\Front\OptionSelectionValidator;
use Option\Service\Front\RemovedLineOptions;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Core\Event\Order\OrderEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Model\CartItemQuery;

/**
 * Judges the options of the cart again when it is ordered: the merchant may have made one
 * mandatory, changed what it asks or taken one off the product, since the line was added.
 */
final readonly class OrderOptionGuardListener implements EventSubscriberInterface
{
    public function __construct(
        private OptionSelectionValidator $validator,
        private RemovedLineOptions $lineOptions,
        private CartItemOptionsEditor $editor,
        private CartOptionRows $cartOptionRows,
        private TranslatorInterface $translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        // Above Thelia\Action\Order::create (128): nothing is written when it refuses.
        return [
            TheliaEvents::ORDER_PAY => ['refuseInvalidOptions', 256],
        ];
    }

    /**
     * @throws OptionAnswersRefusedException
     */
    public function refuseInvalidOptions(OrderEvent $event): void
    {
        $refusals = [];

        foreach (CartItemQuery::create()->filterByCartId($event->getOrder()->getCartId())->orderById()->find() as $cartItem) {
            // The customer cannot change the options of a gift or of a quote.
            if (!$this->editor->isEditable($cartItem)) {
                continue;
            }

            $cartItemId = (int) $cartItem->getId();
            $errors = [
                ...$this->validator->errorsFor(
                    (int) $cartItem->getProductId(),
                    $this->lineOptions->answersOf($cartItemId),
                    $this->lineOptions->outdatedOptionsOf($cartItemId),
                ),
                ...$this->validator->withdrawnErrors($this->cartOptionRows->withdrawnFrom($cartItemId)),
            ];

            if ([] !== $errors) {
                $refusals[] = $this->translator->trans('Change the options of "%product%" in your cart.', [
                    '%product%' => $cartItem->getProduct()->setLocale($this->translator->getLocale())->getTitle() ?: $cartItem->getProduct()->getRef(),
                ], Option::DOMAIN_NAME).' '.implode(' ', $errors);
            }
        }

        if ([] !== $refusals) {
            throw new OptionAnswersRefusedException(implode(' ', $refusals));
        }
    }
}
