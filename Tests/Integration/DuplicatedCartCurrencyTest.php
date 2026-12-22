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
namespace Option\Tests\Integration;

use Option\Enum\OptionInputType;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Tests\Support\OptionFixtures;
use Thelia\Domain\Cart\Service\CartLinePricer;
use Thelia\Model\CartItemQuery;
use Thelia\Model\ProductPriceQuery;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * A cart copied into another currency has its options priced in that currency.
 */
final class DuplicatedCartCurrencyTest extends ActionIntegrationTestCase
{
    use OptionFixtures;

    public function testAFixedAmountIsConvertedWithTheLine(): void
    {
        $eur = $this->factory->currency();
        $jpy = $this->factory->currency(['code' => 'JPY', 'symbol' => '¥', 'rate' => 160.0]);
        $product = $this->product(50);
        $option = $this->optionOf($product, OptionInputType::Text, 10);
        $cart = $this->factory->cart(null, ['currency' => $jpy]);
        $line = $this->addToCart($cart, $product, [$option->getId() => 'Anna']);
        self::assertEqualsWithDelta(9600.0, (float) $line->getPrice(), 0.01);

        $copy = $cart->duplicate(bin2hex(random_bytes(8)), null, $eur, $this->dispatcher, linePricer: $this->getService(CartLinePricer::class));

        $copiedLine = CartItemQuery::create()->findOneByCartId($copy->getId());
        $row = OptionCartItemOrderProductQuery::create()->findOneByCartItemOptionId($copiedLine->getId());
        self::assertSame('Anna', json_decode($row->getCustomizationData(), true)['value']);
        self::assertEqualsWithDelta(10.0, (float) $row->getPrice(), 0.01, '1,600 yen are not 1,600 euros');
        self::assertEqualsWithDelta(60.0, (float) $copiedLine->getPrice(), 0.01);
    }

    public function testTheAmountPickedIsKeptInTheSameCurrency(): void
    {
        $product = $this->product(50);
        $option = $this->optionOf($product, OptionInputType::Text, 10);
        $cart = $this->factory->cart();
        $this->addToCart($cart, $product, [$option->getId() => 'Anna']);
        // The merchant changed the price of the option since.
        ProductPriceQuery::create()
            ->filterByProductSaleElementsId($this->saleElementOf($option->getProduct())->getId())
            ->update(['Price' => '12']);

        $copy = $cart->duplicate(bin2hex(random_bytes(8)), null, null, $this->dispatcher, linePricer: $this->getService(CartLinePricer::class));

        self::assertEqualsWithDelta(60.0, (float) CartItemQuery::create()->findOneByCartId($copy->getId())->getPrice(), 0.01);
    }
}
