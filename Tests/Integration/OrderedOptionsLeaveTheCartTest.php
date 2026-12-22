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
use Option\Model\Map\OptionCartItemOrderProductTableMap;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Model\OptionFileQuery;
use Option\Model\OptionProduct;
use Option\Service\File\OptionFilePolicy;
use Option\Service\File\OptionFilePurger;
use Option\Service\File\OptionFileStorage;
use Option\Service\Front\AttachedOptionsService;
use Option\Service\Front\CartItemOptionsEditor;
use Option\Tests\Support\OptionFixtures;
use Option\Tests\Support\OrderFixtures;
use Option\Tests\Support\RetryingPaymentModule;
use Propel\Runtime\ActiveQuery\Criteria;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Thelia\Core\Translation\Translator;
use Thelia\Model\Cart;
use Thelia\Model\CartItemQuery;
use Thelia\Model\CartQuery;
use Thelia\Model\Map\OrderTableMap;
use Thelia\Model\ModuleQuery;
use Thelia\Model\Order;
use Thelia\Model\OrderProduct;
use Thelia\Model\OrderProductQuery;
use Thelia\Model\OrderQuery;
use Thelia\Model\OrderStatusQuery;
use Thelia\Model\Product;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * The cart stays the one of the session until the order is paid: the customer comes back to it,
 * changes it, and orders it again. What was ordered does not move.
 */
final class OrderedOptionsLeaveTheCartTest extends ActionIntegrationTestCase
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
        $this->engraving = $this->optionOf($this->product, OptionInputType::Text, 10);
        $this->cart = $this->cartReadyToOrder($this->factory->customer($this->factory->customerTitle()));
        $this->addToCart($this->cart, $this->product, [$this->engraving->getId() => 'Anna']);
    }

    public function testTheOrderKeepsItsAnswerWhenTheOptionsOfTheCartChange(): void
    {
        $order = $this->placeOrder($this->cart);

        $this->changeTheAnswer('Bob');

        self::assertSame(['Anna'], $this->answersOf($order));
        self::assertSame(['Bob'], $this->answersOnTheCart());
        self::assertSame([50.0, 10.0], $this->pricesOf($order));
    }

    public function testASecondOrderOfTheSameCartHasItsOwnOptions(): void
    {
        $first = $this->placeOrder($this->cart);
        // A module that takes one payment for each order: a new order is written.
        $this->orderAgain($first);
        $second = $this->placeOrder($this->cart);

        self::assertNotSame((int) $first->getId(), (int) $second->getId());
        self::assertSame([50.0, 10.0], $this->pricesOf($second));
        self::assertSame(['Anna'], $this->answersOf($second));
        self::assertSame(['Anna'], $this->answersOf($first));
        self::assertSame(['Anna'], $this->answersOnTheCart());
    }

    public function testAnOrderOfThe303KeepsItsAnswer(): void
    {
        $order = $this->orderAsThe303WroteIt();

        $this->changeTheAnswer('Bob');

        self::assertSame(['Anna'], $this->answersOf($order));
        self::assertSame(['Bob'], $this->answersOnTheCart());

        $this->orderAgain($order);
        $second = $this->placeOrder($this->cart);
        self::assertSame(['Bob'], $this->answersOf($second));
        self::assertSame(['Anna'], $this->answersOf($order));
        self::assertSame([50.0, 10.0], $this->pricesOf($second));
    }

    public function testACartOrderedOnThe303IsOrderedAgainWithItsOptions(): void
    {
        $first = $this->orderAsThe303WroteIt();
        $this->orderAgain($first);

        $second = $this->placeOrder($this->cart);

        self::assertSame([50.0, 10.0], $this->pricesOf($second));
        self::assertSame(['Anna'], $this->answersOf($second));
        self::assertSame(['Anna'], $this->answersOf($first));
    }

    public function testTheFileOfTheOrderOutlivesTheLineOfTheCart(): void
    {
        $directory = sys_get_temp_dir().'/option-'.bin2hex(random_bytes(6));
        $storage = $this->storageIn($directory);
        $option = $this->optionOf($this->product, OptionInputType::File);
        $path = tempnam(sys_get_temp_dir(), 'option');
        file_put_contents($path, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n");
        $file = $storage->store(new UploadedFile($path, 'plan.pdf', test: true), $option);
        $this->replaceAnswers([$this->engraving->getId() => 'Anna', $option->getId() => $file->getToken()]);

        $order = $this->placeOrder($this->cart);
        $this->changeTheAnswer('Bob');
        OptionFileQuery::create()->filterById($file->getId())->update(['CreatedAt' => new \DateTime('-10 days')]);
        (new OptionFilePurger($storage))->purge();

        self::assertFileExists($storage->path($file));
        self::assertSame(['Anna', 'plan.pdf'], $this->answersOf($order));

        // The merchant takes the product off the order: the line of the option is still there.
        $this->hostLineOf($order)->delete();
        (new OptionFilePurger($storage))->purge();
        self::assertFileExists($storage->path($file));

        unlink($storage->path($file));
        rmdir($directory);
    }

    public function testAnUnpaidOrderIsNotPresentedAgainOnceAnAnswerChanged(): void
    {
        $this->letThePaymentBeRetried();
        $order = $this->placeOrder($this->cart);
        self::assertSame((int) $order->getId(), (int) $this->placeOrder($this->cart)->getId(), 'the same cart pays the same order');

        // Same product, same price: the core sees no difference.
        $this->changeTheAnswer('Bob');
        $second = $this->placeOrder($this->cart);

        self::assertNotSame((int) $order->getId(), (int) $second->getId());
        self::assertSame(['Bob'], $this->answersOf($second));
        self::assertSame(['Anna'], $this->answersOf($order));
    }

    public function testAnUnpaidOrderIsNotPresentedAgainForALineTakenOutAndPutBackWithAnotherAnswer(): void
    {
        $this->letThePaymentBeRetried();
        $order = $this->placeOrder($this->cart);
        $this->forgetWhatWasRead();
        CartItemQuery::create()->findOneByCartId($this->cart->getId())->delete();
        $this->forgetWhatWasRead();
        $this->addToCart(CartQuery::create()->findPk($this->cart->getId()), $this->product, [$this->engraving->getId() => 'Bob']);

        $second = $this->placeOrder($this->cart);

        self::assertNotSame((int) $order->getId(), (int) $second->getId());
        self::assertSame(['Bob'], $this->answersOf($second));
    }

    public function testAnUnpaidOrderInAStatusOfTheShopIsNotPresentedAgainEither(): void
    {
        $this->letThePaymentBeRetried();
        $order = $this->placeOrder($this->cart);
        OrderQuery::create()->filterById($order->getId())->update(['StatusId' => $this->factory->orderStatus()->getId()]);
        OrderTableMap::clearInstancePool();
        (new \ReflectionProperty(OrderStatusQuery::class, 'statusIdListsCache'))->setValue(null, []);
        self::assertSame((int) $order->getId(), (int) $this->placeOrder($this->cart)->getId(), 'the core takes it for an unpaid order');

        $this->changeTheAnswer('Bob');

        self::assertNotSame((int) $order->getId(), (int) $this->placeOrder($this->cart)->getId());
    }

    private function letThePaymentBeRetried(): void
    {
        ModuleQuery::create()->findPk($this->cart->getPaymentModuleId())->setFullNamespace(RetryingPaymentModule::class)->save();
    }

    private function changeTheAnswer(string $answer): void
    {
        $this->replaceAnswers([$this->engraving->getId() => $answer]);
    }

    /**
     * @param array<int, mixed> $answers
     */
    private function replaceAnswers(array $answers): void
    {
        $this->forgetWhatWasRead();
        OptionCartItemOrderProductTableMap::clearInstancePool();
        $this->getService(CartItemOptionsEditor::class)->replace(CartItemQuery::create()->findOneByCartId($this->cart->getId()), $answers);
        OptionCartItemOrderProductTableMap::clearInstancePool();
    }

    /** The order describes the cart no more, as after a change of address: another one is placed. */
    private function orderAgain(Order $order): void
    {
        OrderQuery::create()->filterById($order->getId())->update(['CartFingerprint' => null]);
        OrderTableMap::clearInstancePool();
        OptionCartItemOrderProductTableMap::clearInstancePool();
    }

    /** Until 3.0.3 the row of the cart became the one of the order, and stayed the one of the cart. */
    private function orderAsThe303WroteIt(): Order
    {
        $order = $this->placeOrder($this->cart);
        $lineId = CartItemQuery::create()->findOneByCartId($this->cart->getId())->getId();
        $hostId = $this->hostLineOf($order)->getId();
        OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($lineId)->filterByOrderProductId(null, Criteria::ISNULL)->delete();
        OptionCartItemOrderProductQuery::create()->filterByOrderProductId($hostId)->update(['CartItemOptionId' => $lineId]);
        OptionCartItemOrderProductTableMap::clearInstancePool();

        self::assertSame(1, OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($lineId)->filterByOrderProductId($hostId)->count());

        return $order;
    }

    private function hostLineOf(Order $order): OrderProduct
    {
        return OrderProductQuery::create()->filterByOrderId($order->getId())->orderById()->findOne();
    }

    /**
     * @return list<?string>
     */
    private function answersOf(Order $order): array
    {
        return array_column($this->getService(AttachedOptionsService::class)->forHostOrderProduct((int) $this->hostLineOf($order)->getId()), 'value');
    }

    /**
     * @return list<?string>
     */
    private function answersOnTheCart(): array
    {
        return array_column($this->getService(AttachedOptionsService::class)->forCartItem((int) CartItemQuery::create()->findOneByCartId($this->cart->getId())->getId()), 'value');
    }

    private function storageIn(string $directory): OptionFileStorage
    {
        return new OptionFileStorage(
            $this->getService(OptionFilePolicy::class),
            Translator::getInstance(),
            $directory,
        );
    }
}
