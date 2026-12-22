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
use Option\Model\OptionProduct;
use Option\Tests\Support\OptionFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;
use Thelia\Model\Cart;
use Thelia\Model\CartItemQuery;
use Thelia\Model\Product;
use Thelia\Test\ApiTestCase;
use Thelia\Test\FixtureFactory;

/**
 * The front API adds a product with its options, under the rules of the product page.
 */
final class CartItemOptionsApiTest extends ApiTestCase
{
    use OptionFixtures;

    private FixtureFactory $factory;

    private Cart $cart;

    private Product $product;

    private OptionProduct $option;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->factory = $this->createFixtureFactory();
        $customer = $this->factory->customer($this->factory->customerTitle(), ['password' => 'password']);
        $this->cart = $this->factory->cart($customer);
        $this->token = $this->authenticateAsCustomer($customer);
        $this->product = $this->product(10);
        $this->option = $this->optionOf($this->product, OptionInputType::Text, 5, required: true);
    }

    public function testAnAnswerIsAttachedAndCharged(): void
    {
        $response = $this->addThroughTheApi([['optionId' => (int) $this->option->getId(), 'value' => 'Anna']]);

        self::assertSame(201, $response->getStatusCode(), (string) $response->getContent());
        $options = json_decode((string) $response->getContent(), true)['CartItemOptions']['options'];
        self::assertSame(['value' => 'Anna'], $options[0]['customization']);

        $line = CartItemQuery::create()->findOneByCartId($this->cart->getId());
        self::assertEqualsWithDelta(15.0, (float) $line->getPrice(), 0.00001);
    }

    public function testAMandatoryOptionLeftOutIsRefused(): void
    {
        $response = $this->addThroughTheApi(null);

        self::assertSame(422, $response->getStatusCode());
        self::assertStringContainsString('Engraving', (string) $response->getContent());
        self::assertSame(0, CartItemQuery::create()->filterByCartId($this->cart->getId())->count());
    }

    public function testAnOptionOfAnotherProductIsRefused(): void
    {
        $foreign = $this->optionOf($this->product(10), OptionInputType::Checkbox, 1);

        $response = $this->addThroughTheApi([
            ['optionId' => (int) $this->option->getId(), 'value' => 'Anna'],
            ['optionId' => (int) $foreign->getId()],
        ]);

        self::assertSame(422, $response->getStatusCode());
    }

    #[DataProvider('ticks')]
    public function testABoxIsTickedOrLeftEmpty(mixed $value, bool $ticked): void
    {
        $box = $this->boxOnly();

        $first = $this->addThroughTheApi([['optionId' => (int) $box->getId(), 'value' => $value]]);
        $second = $this->addThroughTheApi([['optionId' => (int) $box->getId(), 'value' => $value]]);

        self::assertSame([201, 201], [$first->getStatusCode(), $second->getStatusCode()], (string) $first->getContent());
        $lines = CartItemQuery::create()->filterByCartId($this->cart->getId())->find();
        self::assertCount(1, $lines, 'the same answer twice is one line');
        self::assertEqualsWithDelta(2.0, (float) $lines->getFirst()->getQuantity(), 0.00001);
        self::assertEqualsWithDelta($ticked ? 13.0 : 10.0, (float) $lines->getFirst()->getPrice(), 0.00001);
    }

    /**
     * @return iterable<string, array{mixed, bool}>
     */
    public static function ticks(): iterable
    {
        yield 'true' => [true, true];
        yield '1' => [1, true];
        yield '"1"' => ['1', true];
        yield '"true"' => ['true', true];
        yield 'false' => [false, false];
        yield '0' => [0, false];
        yield '"0"' => ['0', false];
        yield '"false"' => ['false', false];
    }

    #[DataProvider('notTicks')]
    public function testAnythingElseIsNotAnAnswerToABox(mixed $value): void
    {
        $response = $this->addThroughTheApi([['optionId' => (int) $this->boxOnly()->getId(), 'value' => $value]]);

        self::assertSame(422, $response->getStatusCode());
        self::assertSame(0, CartItemQuery::create()->filterByCartId($this->cart->getId())->count());
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function notTicks(): iterable
    {
        yield 'a text' => ['Anna'];
        yield 'an empty text' => [''];
        yield 'a number' => [2];
        yield 'null' => [null];
    }

    private function boxOnly(): OptionProduct
    {
        $this->product = $this->product(10);

        return $this->optionOf($this->product, OptionInputType::Checkbox, 3);
    }

    public function testTheOptionsOfAProductTellWhatTheyAsk(): void
    {
        $product = $this->product(10);
        $this->optionOf($product, OptionInputType::Choice, required: true, choices: ['Kraft' => 0, 'Silk' => 3]);

        $response = $this->jsonRequest('GET', '/api/front/options?productId='.$product->getId(), format: 'json');
        [$option] = json_decode((string) $response->getContent(), true);

        self::assertSame('choice', $option['inputType']);
        self::assertTrue($option['required']);
        self::assertSame(['Kraft', 'Silk'], array_column($option['choices'], 'title'));
    }

    /**
     * @param list<array<string, mixed>>|null $options
     */
    private function addThroughTheApi(?array $options): Response
    {
        return $this->jsonRequest('POST', '/api/front/cart_items', [
            'cart' => '/api/front/carts/'.$this->cart->getId(),
            'productSaleElements' => '/api/front/product_sale_elements/'.$this->saleElementOf($this->product)->getId(),
            'quantity' => 1,
        ] + (null === $options ? [] : ['CartItemOptions' => ['options' => $options]]), $this->token);
    }
}
