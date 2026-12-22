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

use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;
use Thelia\Model\Order;
use Thelia\Model\OrderQuery;
use Thelia\Model\OrderStatusQuery;

/**
 * Tells the core that the unpaid order of a cart no longer describes it.
 *
 * A payment module may be given the same unpaid order again while the cart has not changed. The
 * core compares the products, the prices and the addresses, not the answers: another text at the
 * same price would be paid on the order that holds the former one. Without its fingerprint, the
 * order is cancelled at the next payment and another is placed.
 */
final readonly class UnpaidOrderOfCart
{
    /**
     * @throws PropelException
     */
    public function forget(int $cartId): void
    {
        // Thelia 3.1 places a new order at each attempt.
        if (!method_exists(Order::class, 'setCartFingerprint')) {
            return;
        }

        OrderQuery::create()
            ->filterByCartId($cartId)
            ->filterByStatusId(OrderStatusQuery::getNotPaidStatusIdList(), Criteria::IN)
            ->filterByCartFingerprint(null, Criteria::ISNOTNULL)
            ->update(['CartFingerprint' => null]);
    }
}
