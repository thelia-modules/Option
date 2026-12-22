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

use Option\Enum\OptionPriceType;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Service\OptionLineResolver;
use Option\Service\OptionPricer;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;
use Thelia\Domain\Cart\DTO\PricedCartLine;
use Thelia\Domain\Cart\Service\CartLineSupplementProviderInterface;
use Thelia\Model\Currency;
use Thelia\Model\Customer;

/**
 * Tells the core what the options of a cart line add to its price, so that a line priced
 * again at the sign-in or before the payment keeps them.
 *
 * Registered by Option::configureServices() on a core that asks for it (3.5).
 */
final readonly class CartLineOptionSupplement implements CartLineSupplementProviderInterface
{
    public function __construct(
        private OptionLineResolver $optionLineResolver,
        private OptionPricer $optionPricer,
    ) {
    }

    /**
     * An amount is the one kept with the line; a percentage follows the price just settled.
     *
     * @param array<int, PricedCartLine> $lines
     *
     * @return array<int, float>
     *
     * @throws PropelException
     */
    public function supplementsOf(array $lines, Currency $currency, ?Customer $customer): array
    {
        $keys = [];

        foreach ($lines as $key => $line) {
            if (null !== $line->line->getId()) {
                $keys[(int) $line->line->getId()] = $key;
            }
        }

        if ([] === $keys) {
            return [];
        }

        $supplements = [];

        foreach (OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId(array_keys($keys), Criteria::IN)->find() as $optionLine) {
            $key = $keys[(int) $optionLine->getCartItemOptionId()];
            $option = $this->optionLineResolver->resolve($optionLine)?->optionProduct;

            $supplements[$key] = ($supplements[$key] ?? 0.0) + (OptionPriceType::Percent === $option?->resolvePriceType()
                ? $this->optionPricer->surchargeOnLine($option, OptionAnswer::currentFromRow($optionLine, $option), $currency, $lines[$key]->chargedPrice(), $lines[$key]->line->getProduct())['untaxed']
                : (float) $optionLine->getPrice());
        }

        return $supplements;
    }
}
