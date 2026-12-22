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

    /** For a file never put in a cart: the page it was sent from is long closed. */
    public const DEFAULT_UNUSED_HOURS = 2;

    private const BATCH_SIZE = 200;

    // An option line stays on an order whose product was taken off.
    private const IS_HELD = 'EXISTS (SELECT 1 FROM option_cart_item_order_product held WHERE held.option_file_id = option_file.id'
        .' AND (held.cart_item_option_id IS NOT NULL OR held.order_product_id IS NOT NULL OR held.option_order_product_id IS NOT NULL))';

    private const IS_ORDERED = 'EXISTS (SELECT 1 FROM option_cart_item_order_product ordered WHERE ordered.option_file_id = option_file.id'
        .' AND (ordered.order_product_id IS NOT NULL OR ordered.option_order_product_id IS NOT NULL))';

    private const WAS_USED = 'EXISTS (SELECT 1 FROM option_cart_item_order_product used WHERE used.option_file_id = option_file.id)';

    public function __construct(
        private OptionFileStorage $storage,
    ) {
    }

    /**
     * @param int $hours       age of a file that was in a cart or an order
     * @param int $unusedHours age of a file that never was
     *
     * @return int how many files were removed, or would be
     *
     * @throws PropelException
     */
    public function purge(int $hours = self::DEFAULT_HOURS, bool $dryRun = false, int $unusedHours = self::DEFAULT_UNUSED_HOURS): int
    {
        return $this->purgeWhere(self::WAS_USED, $hours, $dryRun)
            + $this->purgeWhere('NOT '.self::WAS_USED, min($hours, $unusedHours), $dryRun);
    }

    /**
     * What the files no order holds take. A cart costs a visitor nothing: its files count.
     *
     * @return int in bytes
     *
     * @throws PropelException
     */
    public function unorderedVolume(): int
    {
        return (int) OptionFileQuery::create()
            ->add('ordered', 'NOT '.self::IS_ORDERED, Criteria::CUSTOM)
            ->withColumn('SUM(option_file.size)', 'volume')
            ->select(['volume'])
            ->findOne();
    }

    private static function unheld(): OptionFileQuery
    {
        return OptionFileQuery::create()->add('held', 'NOT '.self::IS_HELD, Criteria::CUSTOM);
    }

    /**
     * @throws PropelException
     */
    private function purgeWhere(string $condition, int $hours, bool $dryRun): int
    {
        $before = new \DateTimeImmutable(\sprintf('-%d hours', max(1, $hours)));
        $purged = 0;
        $lastId = 0;

        do {
            $files = self::unheld()
                ->add('used', $condition, Criteria::CUSTOM)
                ->filterById($lastId, Criteria::GREATER_THAN)
                ->filterByCreatedAt($before, Criteria::LESS_THAN)
                ->orderById(Criteria::ASC)
                ->limit(self::BATCH_SIZE)
                ->find();

            foreach ($files as $file) {
                $lastId = (int) $file->getId();
                ++$purged;

                if (!$dryRun) {
                    $this->remove($file);
                }
            }
        } while (self::BATCH_SIZE === \count($files));

        return $purged;
    }

    private function remove(OptionFile $file): void
    {
        // What a deleted line leaves behind: its foreign keys are emptied, the row stays.
        OptionCartItemOrderProductQuery::create()->filterByOptionFileId($file->getId())->delete();

        $this->storage->delete($file);
    }
}
