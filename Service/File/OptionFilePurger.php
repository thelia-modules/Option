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

namespace Option\Service\File;

use Option\Model\OptionCartItemOrderProductQuery;
use Option\Model\OptionFile;
use Option\Model\OptionFileQuery;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;

/**
 * Removes the files no cart and no order holds: sent then never added to the cart, or left
 * by a cart line or an order since deleted.
 */
final readonly class OptionFilePurger
{
    /** Long enough for a visitor who sends a file and comes back to the page the next day. */
    public const DEFAULT_HOURS = 48;

    private const BATCH_SIZE = 200;

    public function __construct(
        private OptionFileStorage $storage,
    ) {
    }

    /**
     * @return int how many files were removed, or would be
     *
     * @throws PropelException
     */
    public function purge(int $hours = self::DEFAULT_HOURS, bool $dryRun = false): int
    {
        $before = new \DateTimeImmutable(\sprintf('-%d hours', max(1, $hours)));
        $purged = 0;
        $lastId = 0;

        do {
            $files = OptionFileQuery::create()
                ->filterById($lastId, Criteria::GREATER_THAN)
                ->filterByCreatedAt($before, Criteria::LESS_THAN)
                ->orderById(Criteria::ASC)
                ->limit(self::BATCH_SIZE)
                ->find();

            foreach ($files as $file) {
                $lastId = (int) $file->getId();

                if ($this->isHeld($file)) {
                    continue;
                }

                ++$purged;

                if (!$dryRun) {
                    $this->remove($file);
                }
            }
        } while (self::BATCH_SIZE === \count($files));

        return $purged;
    }

    private function isHeld(OptionFile $file): bool
    {
        return OptionCartItemOrderProductQuery::create()
            ->filterByOptionFileId($file->getId())
            ->filterByCartItemOptionId(null, Criteria::ISNOTNULL)
            ->_or()
            ->filterByOrderProductId(null, Criteria::ISNOTNULL)
            // The product was taken off the order, the line of its option was not.
            ->_or()
            ->filterByOptionOrderProductId(null, Criteria::ISNOTNULL)
            ->exists();
    }

    private function remove(OptionFile $file): void
    {
        // What a deleted line leaves behind: its foreign keys are emptied, the row stays.
        OptionCartItemOrderProductQuery::create()->filterByOptionFileId($file->getId())->delete();

        $this->storage->delete($file);
    }
}
