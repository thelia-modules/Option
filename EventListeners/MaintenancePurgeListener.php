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

use Option\Service\File\OptionFilePurger;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Thelia\Core\Event\Maintenance\MaintenancePurgeEvent;
use Thelia\Core\Event\TheliaEvents;

/**
 * Lets the maintenance command of the shop remove the files nobody holds.
 */
final readonly class MaintenancePurgeListener
{
    public function __construct(
        private OptionFilePurger $purger,
    ) {
    }

    #[AsEventListener(TheliaEvents::MAINTENANCE_PURGE)]
    public function purge(MaintenancePurgeEvent $event): void
    {
        // The first cores of the 3.0 line do not tell a dry run: they have none to tell.
        $dryRun = method_exists($event, 'isDryRun') && $event->isDryRun();
        $purged = $this->purger->purge(dryRun: $dryRun);

        $event->addResult(\sprintf($dryRun ? 'Option: %d orphan file(s) would be removed' : 'Option: %d orphan file(s) removed', $purged));
    }
}
