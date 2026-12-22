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

namespace Option\Exception;

use Thelia\Domain\Checkout\Exception\CheckoutException;

/**
 * A line of the cart does not hold the answers its product asks for. The message is
 * translated, for the customer.
 */
final class OptionAnswersRefusedException extends CheckoutException
{
}
