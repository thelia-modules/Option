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
use Option\Model\OptionProduct;
use Option\Service\Front\CartItemOptionsEditor;
use Option\Service\Front\SelectedOptionsStore;
use Option\Tests\Support\OptionFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\FormInterface;
use Thelia\Core\Event\Cart\CartEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Core\Form\FormServiceInterface;
use Thelia\Domain\Cart\Exception\InvalidCartException;
use Thelia\Form\Definition\FrontForm;
use Thelia\Model\CartItem;
use Thelia\Model\CartItemQuery;
use Thelia\Model\PriceList;
use Thelia\Model\PriceListItem;
use Thelia\Model\Product;
use Thelia\Model\ProductPriceQuery;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * The cart judges the answers itself, whoever adds the product, and charges them.
 */
final class OptionAnswersInCartTest extends ActionIntegrationTestCase
{
    use OptionFixtures;

    public function testAMandatoryOptionLeftOutRefusesTheProduct(): void
    {
        $product = $this->product(10);
        $this->optionOf($product, OptionInputType::Text, 5, required: true);
        $cart = $this->factory->cart();

        try {
            $this->addToCart($cart, $product);
            self::fail('The cart took a product without its mandatory option.');
        } catch (InvalidCartException $exception) {
            self::assertStringContainsString('Engraving', $exception->getMessage());
        }

        self::assertSame(0, CartItemQuery::create()->filterByCartId($cart->getId())->count(), 'nothing was written');
    }

    #[DataProvider('refusedAnswers')]
    public function testAnAnswerThePageWouldNotLetThroughIsRefused(OptionInputType $inputType, mixed $answer): void
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, $inputType, choices: OptionInputType::Choice === $inputType ? ['Red' => 1] : []);

        $this->expectException(InvalidCartException::class);
        $this->addToCart($this->factory->cart(), $product, [$option->getId() => $answer]);
    }

    /**
     * @return iterable<string, array{OptionInputType, mixed}>
     */
    public static function refusedAnswers(): iterable
    {
        yield 'a text over its limit' => [OptionInputType::Text, str_repeat('a', 51)];
        yield 'a long text over its limit' => [OptionInputType::LongText, str_repeat('a', 2001)];
        yield 'a choice of no list' => [OptionInputType::Choice, '999999'];
        yield 'a day that does not exist' => [OptionInputType::Date, '2026-02-30'];
        yield 'a file never sent' => [OptionInputType::File, str_repeat('a', 64)];
    }

    public function testAChoiceAddsItsSurchargeToTheOneOfTheOption(): void
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, OptionInputType::Choice, 2, choices: ['Kraft' => 0, 'Silk' => 3]);
        [, $silk] = $option->choicesInOrder();

        $line = $this->addToCart($this->factory->cart(), $product, [$option->getId() => (string) $silk->getId()]);

        self::assertEqualsWithDelta(15.0, (float) $line->getPrice(), 0.00001);
        self::assertSame(['value' => 'Silk', 'type' => 'choice', 'choice' => (int) $silk->getId(), 'option_title' => 'Engraving'], $this->dataOn($line));
    }

    public function testAProportionalSurchargeFollowsThePriceOfTheProduct(): void
    {
        $product = $this->product(80);
        $option = $this->optionOf($product, OptionInputType::Checkbox, percentage: 10);

        $line = $this->addToCart($this->factory->cart(), $product, [$option->getId() => true]);

        self::assertEqualsWithDelta(88.0, (float) $line->getPrice(), 0.00001);
    }

    public function testAnOptionInPromotionIsChargedAtThePriceThePageShows(): void
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, OptionInputType::Checkbox, 8);
        $saleElement = $this->saleElementOf($option->getProduct());
        $saleElement->setPromo(1)->save();
        $saleElement->getProductPrices()->getFirst()->setPromoPrice('6')->save();

        $line = $this->addToCart($this->factory->cart(), $product, [$option->getId() => true]);

        self::assertEqualsWithDelta(16.0, (float) $line->getPrice(), 0.00001);
    }

    /**
     * The options are added to the price the core settled for the customer, and a line without
     * options is none of the module's business.
     */
    public function testThePriceOfACustomerGroupIsKept(): void
    {
        $customer = $this->factory->customer($this->factory->customerTitle());
        $group = $this->factory->customerGroup();
        $this->factory->assignCustomerGroup($customer, $group);

        [$plain, $optioned] = [$this->product(10), $this->product(10)];
        foreach ([$plain, $optioned] as $product) {
            $this->factory->customerGroupProductPrice($group, $this->saleElementOf($product), $this->factory->currency(), 7.0, 7.0);
        }
        $option = $this->optionOf($optioned, OptionInputType::Checkbox, 5);

        $cart = $this->factory->cart($customer);
        $plainLine = $this->addToCart($cart, $plain);
        $optionedLine = $this->addToCart($cart, $optioned, [$option->getId() => true]);

        self::assertEqualsWithDelta(7.0, (float) CartItemQuery::create()->findPk($plainLine->getId())->getPrice(), 0.00001);
        self::assertEqualsWithDelta(12.0, (float) $optionedLine->getPrice(), 0.00001);
    }

    public function testTheOptionsOfALineAreChangedWithItsPrice(): void
    {
        [$line, $option] = $this->lineWithAWrapping();
        [$kraft] = $option->choicesInOrder();

        $this->getService(CartItemOptionsEditor::class)->replace($line, [$option->getId() => (string) $kraft->getId()]);

        self::assertEqualsWithDelta(11.0, (float) CartItemQuery::create()->findPk($line->getId())->getPrice(), 0.00001);
        self::assertSame('Kraft', $this->dataOn($line)['value']);
    }

    public function testARefusedChangeLeavesTheLineAsItWas(): void
    {
        [$line, $option] = $this->lineWithAWrapping();

        try {
            $this->getService(CartItemOptionsEditor::class)->replace($line, [$option->getId() => '']);
            self::fail('The mandatory option was emptied.');
        } catch (InvalidCartException) {
        }

        self::assertEqualsWithDelta(13.0, (float) CartItemQuery::create()->findPk($line->getId())->getPrice(), 0.00001);
        self::assertSame('Silk', $this->dataOn($line)['value']);
    }

    public function testThePageCountsTheAnswersAsTheCartDoes(): void
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, OptionInputType::Text, 5);
        $answer = [$option->getId() => 'Anna'];

        $priceWithAnswers = $this->priceWithAnswers($product, $answer);

        self::assertEqualsWithDelta(
            (float) $this->addToCart($this->factory->cart(), $product, $answer)->getPrice(),
            $priceWithAnswers(10.0, false),
            0.00001,
        );
    }

    /**
     * The surcharge of a tier is a share of the price of the tier; the struck price gets the
     * surcharge of the price charged, since a line of the cart has only one.
     */
    public function testAShareOfThePriceFollowsTheTierAndThePromotion(): void
    {
        $product = $this->product(100);
        $option = $this->optionOf($product, OptionInputType::Text, percentage: 10);
        $answer = [$option->getId() => 'Anna'];
        $priceList = (new PriceList())->setCode('option-tiers')->setCurrencyId($this->factory->currency()->getId())->setForEveryone(1);
        $priceList->save();
        (new PriceListItem())->setPriceListId($priceList->getId())->setProductSaleElementsId($this->saleElementOf($product)->getId())
            ->setMinQuantity(10)->setPrice('80')->save();

        $priceWithAnswers = $this->priceWithAnswers($product, $answer);

        $line = $this->addToCart($this->factory->cart(), $product, $answer, 10);
        self::assertEqualsWithDelta(88.0, (float) $line->getPrice(), 0.00001);
        self::assertEqualsWithDelta(88.0, $priceWithAnswers(80.0, false), 0.00001);
        self::assertEqualsWithDelta(110.0, $priceWithAnswers(100.0, false), 0.00001);

        $promotion = $this->product(100);
        $this->saleElementOf($promotion)->setPromo(1)->save();
        ProductPriceQuery::create()->findOneByProductSaleElementsId($this->saleElementOf($promotion)->getId())->setPromoPrice('80')->save();
        $option = $this->optionOf($promotion, OptionInputType::Text, percentage: 10);
        $answer = [$option->getId() => 'Anna'];

        $priceWithAnswers = $this->priceWithAnswers($promotion, $answer);
        $line = $this->addToCart($this->factory->cart(), $promotion, $answer);
        self::assertEqualsWithDelta((float) $line->getPromoPrice(), $priceWithAnswers(80.0, false), 0.00001);
        self::assertEqualsWithDelta(108.0, (float) $line->getPrice(), 0.00001);
        self::assertEqualsWithDelta(108.0, $priceWithAnswers(100.0, false, 80.0), 0.00001);
    }

    /**
     * @param array<int, mixed> $answers
     */
    private function priceWithAnswers(Product $product, array $answers): \Closure
    {
        $form = $this->cartForm($product);
        $form->submit([
            'product' => $product->getId(),
            'product_sale_elements_id' => $this->saleElementOf($product)->getId(),
            'quantity' => 1,
            'options' => $answers,
        ], false);

        return $form->createView()['options']->vars['price_with_answers'];
    }

    public function testARemovedLinePutBackFindsItsOptionsAgain(): void
    {
        [$line] = $this->lineWithAWrapping();
        $cart = $line->getCart();
        $product = $line->getProduct();
        $removedId = (int) $line->getId();
        $this->dispatch((new CartEvent($cart))->setCartItemId($removedId), TheliaEvents::CART_DELETEITEM);
        // The undo comes with another request: nothing is left of the answers of the first one.
        $this->getService(SelectedOptionsStore::class)->set((int) $product->getId(), []);

        $this->cartForm()->submit([
            'product' => $product->getId(),
            'product_sale_elements_id' => $this->saleElementOf($product)->getId(),
            'quantity' => 1,
            'restored_cart_item_id' => $removedId,
        ]);
        $event = (new CartEvent($cart))
            ->setProductId($product->getId())
            ->setProductSaleElementsId($this->saleElementOf($product)->getId())
            ->setQuantity(1)
            ->setNewness(true)
            ->setAppend(true);
        $this->dispatch($event, TheliaEvents::CART_ADDITEM);

        self::assertSame('Silk', $this->dataOn($event->getCartItem())['value']);
    }

    private function cartForm(?Product $product = null): FormInterface
    {
        return $this->getService(FormServiceInterface::class)->getFormByName(FrontForm::CART_ADD, null === $product ? [] : [
            'product' => $product->getId(),
            'product_sale_elements_id' => $this->saleElementOf($product)->getId(),
            'quantity' => 1,
        ]);
    }

    /**
     * @return array{CartItem, OptionProduct}
     */
    private function lineWithAWrapping(): array
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, OptionInputType::Choice, required: true, choices: ['Kraft' => 1, 'Silk' => 3]);
        [, $silk] = $option->choicesInOrder();

        return [$this->addToCart($this->factory->cart(), $product, [$option->getId() => (string) $silk->getId()]), $option];
    }

    /**
     * @return array<string, mixed>
     */
    private function dataOn(CartItem $line): array
    {
        $row = OptionCartItemOrderProductQuery::create()->findOneByCartItemOptionId($line->getId());

        return json_decode((string) $row?->getCustomizationData(), true);
    }
}
