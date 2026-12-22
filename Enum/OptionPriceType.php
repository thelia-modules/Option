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

namespace Option\Enum;

/**
 * What the surcharge of an option is: an amount, or a share of the price of the product.
 */
enum OptionPriceType: string
{
    case Fixed = 'fixed';
    case Percent = 'percent';
}
