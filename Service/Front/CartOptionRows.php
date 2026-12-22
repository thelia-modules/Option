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
namespace Option\Service\Front;

use Option\Model\OptionCartItemOrderProduct;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Service\OptionLineResolver;
use Propel\Runtime\Exception\PropelException;

/**
 * Keeps the options of a cart line apart from the ones of the orders made from it.
 *
 * The cart stays the one of the session until the order is paid, so a line can be changed, or
 * ordered again, after an order was placed. An order holds copies, whose cart line is empty.
 * Until 3.0.3 one row was both: it is split here the first time the line is touched.
 */
final readonly class CartOptionRows
{
    public function __construct(
        private OptionLineResolver $optionLineResolver,
    ) {
    }

    /**
     * The rows of the line that no order holds. To be read through this before any of them is written.
     *
     * @return list<OptionCartItemOrderProduct>
     *
     * @throws PropelException
     */
    public function ofCartItem(int $cartItemId): array
    {
        $rows = [];

        foreach (OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($cartItemId)->orderById()->find() as $row) {
            if (null === $row->getOrderProductId()) {
                $rows[] = $row;

                continue;
            }

            $own = self::copyOf($row)->setCartItemOptionId($cartItemId);
            $own->save();
            $row->setCartItemOptionId(null)->save();
            $rows[] = $own;
        }

        return $rows;
    }

    /**
     * @throws PropelException
     */
    public function copyToOrder(int $cartItemId, int $orderProductId): void
    {
        // Told twice of the same order, the options are not charged twice.
        if (OptionCartItemOrderProductQuery::create()->filterByOrderProductId($orderProductId)->exists()) {
            return;
        }

        foreach ($this->ofCartItem($cartItemId) as $row) {
            self::copyOf($row)->setOrderProductId($orderProductId)->save();
        }
    }

    /**
     * @throws PropelException
     */
    public function delete(int $cartItemId): void
    {
        foreach ($this->ofCartItem($cartItemId) as $row) {
            $row->delete();
        }
    }

    /**
     * The options of the line the merchant took off the product since, or deleted.
     *
     * @return list<?string> their titles, null for one that was not kept
     *
     * @throws PropelException
     */
    public function withdrawnFrom(int $cartItemId): array
    {
        $titles = [];

        foreach (OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($cartItemId)->orderById()->find() as $row) {
            if (null === $this->optionLineResolver->resolve($row)) {
                $titles[] = OptionAnswer::optionTitle($row);
            }
        }

        return $titles;
    }

    /** The same option and answer, on no line. */
    private static function copyOf(OptionCartItemOrderProduct $row): OptionCartItemOrderProduct
    {
        return $row->copy()
            ->setCartItemOptionId(null)
            ->setOrderProductId(null)
            ->setOptionOrderProductId(null);
    }
}
