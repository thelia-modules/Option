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
use Option\EventListeners\OrderOptionGuardListener;
use Option\EventListeners\ProductUpdateListener;
use Option\Exception\OptionAnswersRefusedException;
use Option\Hook\Theme\CartItemOptionsHook;
use Option\Model\Map\OptionCartItemOrderProductTableMap;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Model\OptionProduct;
use Option\Model\ProductAvailableOptionQuery;
use Option\Service\Front\AttachedOptionsService;
use Option\Service\Front\CartItemOptionsEditor;
use Option\Service\Front\CartOptionRows;
use Option\Service\OptionProductService;
use Option\Tests\Support\OptionFixtures;
use Option\Tests\Support\OrderFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use Thelia\Core\Event\Product\ProductSetTemplateEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Model\Cart;
use Thelia\Model\CartItem;
use Thelia\Model\CartItemQuery;
use Thelia\Model\OrderProductQuery;
use Thelia\Model\Product;
use Thelia\Model\Template;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * The merchant takes an option off a product, or deletes it, while carts already hold it.
 */
final class WithdrawnOptionTest extends ActionIntegrationTestCase
{
    use OptionFixtures;
    use OrderFixtures;

    private Product $product;

    private OptionProduct $engraving;

    private Cart $cart;

    protected function setUp(): void
    {
        parent::setUp();

        $this->stubTheDeliveryAndThePayment();
        $this->product = $this->product(50);
        $this->engraving = $this->optionOf($this->product, OptionInputType::Text, 10, title: 'Engraving');
        $this->cart = $this->cartReadyToOrder($this->factory->customer($this->factory->customerTitle()));
        $this->addToCart($this->cart, $this->product, [$this->engraving->getId() => 'Anna']);
    }

    #[DataProvider('withdrawals')]
    public function testTheCartStillShowsWhatItChargesAndTheOrderIsRefused(bool $deleted): void
    {
        $this->withdraw($deleted);

        $shown = $this->getService(AttachedOptionsService::class)->forCartItem((int) $this->line()->getId());
        self::assertSame(['Engraving'], array_column($shown, 'title'));
        self::assertSame(['Anna'], array_column($shown, 'value'));

        try {
            $this->placeOrder($this->cart);
            self::fail('The option was charged without being on the order.');
        } catch (OptionAnswersRefusedException $refusal) {
            self::assertStringContainsString((string) $this->product->setLocale('en_US')->getTitle(), $refusal->getMessage());
            self::assertStringContainsString('Engraving: This option is no longer offered.', $refusal->getMessage());
        }
    }

    /**
     * @return iterable<string, array{bool}>
     */
    public static function withdrawals(): iterable
    {
        yield 'taken off the product' => [false];
        yield 'deleted' => [true];
    }

    public function testALineThatDoesNotNameItsOptionIsRefusedAsWell(): void
    {
        OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($this->line()->getId())->update(['CustomizationData' => '{"value":"Anna"}']);
        $this->withdraw();

        $this->expectException(OptionAnswersRefusedException::class);
        $this->expectExceptionMessage('One of its options is no longer offered.');
        $this->placeOrder($this->cart);
    }

    public function testChangingTheOptionsTakesItOffWithItsAmount(): void
    {
        $this->withdraw();
        // The product takes no option any more: the customer still needs the form.
        $html = $this->getService(CartItemOptionsHook::class)->render('cart.item.bottom', ['cart_item_id' => $this->line()->getId()]);
        self::assertStringContainsString('/option/cart-item/'.$this->line()->getId(), $html);
        self::assertStringContainsString('Engraving: This option is no longer offered.', $html);

        $this->getService(CartItemOptionsEditor::class)->replace($this->line(), []);

        self::assertEqualsWithDelta(50.0, (float) $this->line()->getPrice(), 0.00001);
        self::assertFalse(OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($this->line()->getId())->exists());
        self::assertSame([50.0], $this->pricesOf($this->placeOrder($this->cart)));
    }

    public function testAProductAddedAgainDoesNotJoinThatLine(): void
    {
        $this->withdraw();
        $this->addToCart($this->cart, $this->product);

        self::assertSame(2, CartItemQuery::create()->filterByCartId($this->cart->getId())->count());
    }

    public function testACartTheCustomerCannotChangeIsOrderedWithTheOptionItCharges(): void
    {
        foreach ($this->dispatcher->getListeners(TheliaEvents::ORDER_PAY) as $listener) {
            if (\is_array($listener) && $listener[0] instanceof OrderOptionGuardListener) {
                $this->dispatcher->removeListener(TheliaEvents::ORDER_PAY, $listener);
            }
        }
        $this->withdraw(true);

        $order = $this->placeOrder($this->cart);

        self::assertSame([50.0, 10.0], $this->pricesOf($order));
        self::assertSame(1, OrderProductQuery::create()->filterByOrderId($order->getId())->filterByTitle('Engraving')->count());
    }

    public function testAnOptionTheTemplateStillGivesIsNotTakenOffThenPutBack(): void
    {
        $template = (new Template())->setLocale('en_US')->setName('Rings');
        $template->save();
        $gift = $this->optionOf($this->product(10), OptionInputType::Text, title: 'Gift');
        $this->getService(OptionProductService::class)->setOptionOnTemplateProducts($template, (int) $gift->getId());
        $this->getService(OptionProductService::class)->setOptionOnProduct((int) $this->product->getId(), (int) $gift->getId(), OptionProductService::ADDED_BY_TEMPLATE);
        $line = $this->addToCart($this->cart, $this->product, [$gift->getId() => 'Paul']);

        $this->product->clearProductAvailableOptions();
        $this->getService(ProductUpdateListener::class)->updateWithTemplateOptions(new ProductSetTemplateEvent($this->product, $template->getId()));

        self::assertSame([], $this->getService(CartOptionRows::class)->withdrawnFrom((int) $line->getId()));
    }

    private function withdraw(bool $deleted = false): void
    {
        $deleted
            ? $this->engraving->getProduct()->delete()
            : ProductAvailableOptionQuery::create()->filterByOptionId($this->engraving->getId())->delete();
        OptionCartItemOrderProductTableMap::clearInstancePool();
        $this->forgetWhatWasRead();
    }

    private function line(): CartItem
    {
        $this->forgetWhatWasRead();

        return CartItemQuery::create()->findOneByCartId($this->cart->getId());
    }
}
