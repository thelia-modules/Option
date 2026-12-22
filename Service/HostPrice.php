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

namespace Option\Service;

/**
 * The untaxed unit prices of a cart line without its options.
 */
final readonly class HostPrice
{
    /**
     * @param ?float $promoPrice null when only the catalog price is known
     */
    public function __construct(
        public float $price,
        public ?float $promoPrice,
        public bool $promo,
    ) {
    }

    public function charged(): float
    {
        return $this->promo && null !== $this->promoPrice ? $this->promoPrice : $this->price;
    }
}
