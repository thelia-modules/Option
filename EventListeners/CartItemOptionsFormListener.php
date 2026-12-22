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

use Option\Form\CartItemOptionsForm;
use Option\Service\Front\OptionFieldsBuilder;
use Option\Service\Front\RemovedLineOptions;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Core\Event\TheliaFormEvent;
use Thelia\Model\CartItemQuery;

/**
 * Puts the options of the product, answered as they are on the line, in the form that
 * changes them.
 */
final readonly class CartItemOptionsFormListener implements EventSubscriberInterface
{
    public function __construct(
        private OptionFieldsBuilder $optionFields,
        private RemovedLineOptions $lineOptions,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            TheliaEvents::FORM_AFTER_BUILD.'.'.CartItemOptionsForm::getName() => 'addOptionFields',
        ];
    }

    public function addOptionFields(TheliaFormEvent $event): void
    {
        $builder = $event->getForm()->getFormBuilder();
        $data = $builder->getData();
        $cartItem = \is_array($data) ? CartItemQuery::create()->findPk((int) ($data['cart_item_id'] ?? 0)) : null;

        if (null !== $cartItem) {
            $this->optionFields->addTo(
                $builder,
                (int) $cartItem->getProductId(),
                $this->lineOptions->answersOf((int) $cartItem->getId()),
            );
        }
    }
}
