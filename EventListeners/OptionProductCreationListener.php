<?php

declare(strict_types=1);

namespace Option\EventListeners;

use Option\Enum\OptionInputType;
use Option\Event\OptionProductCreateEvent;
use Option\Model\OptionProductQuery;
use Propel\Runtime\Exception\PropelException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Thelia\Core\Event\Product\ProductCreateEvent;
use Thelia\Core\Event\TheliaEvents;

class OptionProductCreationListener implements EventSubscriberInterface
{
    /**
     * @throws PropelException
     */
    public function createOption(ProductCreateEvent $event): void
    {
        if (!$event instanceof OptionProductCreateEvent || !$event->isOption()) {
            return;
        }

        $inputType = $event->getInputType()
            ?? ($event->isCustomizable() ? OptionInputType::Text : OptionInputType::Checkbox);

        OptionProductQuery::create()
            ->filterByProductId($event->getProduct()->getId())
            ->findOneOrCreate()
            ->applyInputType($inputType)
            ->setIsRequired($event->isRequired())
            ->save();
    }

    public static function getSubscribedEvents(): array
    {
        return [
            TheliaEvents::PRODUCT_CREATE => ['createOption', 100],
        ];
    }
}