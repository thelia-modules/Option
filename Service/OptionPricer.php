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

use Option\Enum\OptionInputType;
use Option\Enum\OptionPriceType;
use Option\Model\OptionProduct;
use Propel\Runtime\Exception\PropelException;
use Thelia\Domain\Taxation\TaxEngine\Calculator;
use Thelia\Domain\Taxation\TaxEngine\TaxEngine;
use Thelia\Model\Currency;
use Thelia\Model\Product;
use Thelia\Model\ProductQuery;

/**
 * What an option costs, for the answer it was given.
 *
 * The one place that works it out: the product page, the cart and the API show and charge
 * the same figure. A choice adds its own surcharge to the one of its option; both are
 * amounts, or both are shares of the price of the product.
 */
final readonly class OptionPricer
{
    public function __construct(
        private OptionService $optionService,
        private TaxEngine $taxEngine,
    ) {
    }

    /**
     * The surcharge of one unit, taxed by the tax rule of the option.
     *
     * @param float $hostPrice untaxed unit price of the product the option goes with
     *
     * @throws PropelException
     */
    public function taxedSurcharge(OptionProduct $option, true|string|null $value, Currency $currency, float $hostPrice): float
    {
        // Not OptionProduct::getProduct(): typed as never null, it is null for a removed product.
        $product = ProductQuery::create()->findPk($option->getProductId());

        if (!$product instanceof Product) {
            return 0.0;
        }

        $choiceSurcharge = 0.0;

        if (OptionInputType::Choice === $option->resolveInputType() && \is_string($value)) {
            $choiceSurcharge = (float) $option->choice((int) $value)?->getSurcharge();
        }

        if (OptionPriceType::Percent === $option->resolvePriceType()) {
            $percentage = (float) $option->getPercentage() + $choiceSurcharge;

            return $this->tax($product, round($hostPrice * $percentage / 100, 6));
        }

        $price = (float) $this->optionService->getOptionTaxedPrice(
            $product,
            (bool) $product->getDefaultSaleElements()->getPromo(),
            $currency,
        );

        return 0.0 === $choiceSurcharge ? $price : $price + $this->tax($product, $this->convert($choiceSurcharge, $currency));
    }

    /**
     * The surcharge as a cart line keeps it.
     *
     * @param float $hostPrice untaxed unit price of the product of the line
     *
     * @return array{untaxed: float, taxed: float}
     *
     * @throws PropelException
     */
    public function surchargeOnLine(OptionProduct $option, true|string|null $value, Currency $currency, float $hostPrice, Product $host): array
    {
        $taxed = $this->taxedSurcharge($option, $value, $currency, $hostPrice);

        return ['untaxed' => round($this->untaxedOn($host, $taxed), 6), 'taxed' => round($taxed, 6)];
    }

    /**
     * The part of a taxed surcharge the untaxed price of the product carries: the line of the
     * cart is taxed as a whole, by the rule of the product.
     *
     * @throws PropelException
     */
    public function untaxedOn(Product $host, float $taxedSurcharge): float
    {
        // A country the tax rule says nothing of: the calculator refuses to work without a tax to
        // take off, and the surcharge holds none.
        if (1.0 === (float) $host->getTaxedPrice($this->taxEngine->getDeliveryCountry(), 1.0, $this->taxEngine->getDeliveryState())) {
            return $taxedSurcharge;
        }

        $calculator = new Calculator();
        $calculator->load($host, $this->taxEngine->getDeliveryCountry(), $this->taxEngine->getDeliveryState());

        return (float) $calculator->getUntaxedPrice($taxedSurcharge);
    }

    /**
     * The surcharge a choice adds to its option, taxed, or its share of the price in percent.
     *
     * @throws PropelException
     */
    public function displayedChoiceSurcharge(OptionProduct $option, float $surcharge, Currency $currency): float
    {
        $product = ProductQuery::create()->findPk($option->getProductId());

        if (0.0 === $surcharge || !$product instanceof Product || OptionPriceType::Percent === $option->resolvePriceType()) {
            return $surcharge;
        }

        return $this->tax($product, $this->convert($surcharge, $currency));
    }

    /**
     * @throws PropelException
     */
    private function tax(Product $product, float $untaxedPrice): float
    {
        return (float) $product->getTaxedPrice(
            $this->taxEngine->getDeliveryCountry(),
            $untaxedPrice,
            $this->taxEngine->getDeliveryState(),
        );
    }

    /** The surcharge of a choice is written in the default currency of the shop. */
    private function convert(float $amount, Currency $currency): float
    {
        return $currency->getByDefault() ? $amount : $amount * (float) $currency->getRate();
    }
}
