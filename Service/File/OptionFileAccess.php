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
use Thelia\Model\CartItemQuery;
use Thelia\Model\OrderProductQuery;

/**
 * Who, on the front office, may read a file: the customer whose order holds it, and the
 * visitor whose cart does. Knowing its token gives no right to read it.
 */
final readonly class OptionFileAccess
{
    public function isGranted(OptionFile $file, ?int $customerId, ?int $sessionCartId): bool
    {
        if (null === $customerId && null === $sessionCartId) {
            return false;
        }

        foreach (OptionCartItemOrderProductQuery::create()->filterByOptionFileId($file->getId())->find() as $row) {
            if (null !== $row->getOrderProductId()) {
                // Once ordered, the order alone tells whose file it is.
                $order = OrderProductQuery::create()->findPk($row->getOrderProductId())?->getOrder();

                if (null !== $customerId && null !== $order && $customerId === (int) $order->getCustomerId()) {
                    return true;
                }

                continue;
            }

            $cart = null === $row->getCartItemOptionId() ? null : CartItemQuery::create()->findPk($row->getCartItemOptionId())?->getCart();

            if (null === $cart) {
                continue;
            }

            if (null !== $cart->getCustomerId()) {
                if ($customerId === (int) $cart->getCustomerId()) {
                    return true;
                }

                continue;
            }

            if (null !== $sessionCartId && $sessionCartId === (int) $cart->getId()) {
                return true;
            }
        }

        return false;
    }
}
