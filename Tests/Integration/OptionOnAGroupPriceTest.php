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
use PHPUnit\Framework\Attributes\DataProvider;
use Propel\Runtime\Propel;
use Thelia\Core\Event\Customer\CustomerLoginEvent;
use Thelia\Core\Event\Delivery\DeliveryPostageEvent;
use Thelia\Core\Event\Order\OrderPaymentEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Core\Security\SecurityContext;
use Thelia\Domain\Cart\Exception\CartPricesChangedException;
use Thelia\Domain\Cart\Service\CartLineSupplementProviderInterface;
use Thelia\Domain\Checkout\DTO\OrderPaymentRequest;
use Thelia\Domain\Checkout\Service\CheckoutPaymentService;
use Thelia\Model\Cart;
use Thelia\Model\CartItem;
use Thelia\Model\CartItemQuery;
use Thelia\Model\CartQuery;
use Thelia\Model\Customer;
use Thelia\Model\CustomerGroup;
use Thelia\Model\Map\CartItemTableMap;
use Thelia\Model\Map\CartTableMap;
use Thelia\Model\Map\CustomerTableMap;
use Thelia\Model\ModuleQuery;
use Thelia\Model\OrderPostage;
use Thelia\Model\OrderProductQuery;
use Thelia\Model\PriceList;
use Thelia\Model\PriceListItem;
use Thelia\Model\Product;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * On a shop where a group has its own prices, the core prices the lines again at the sign-in
 * and before the payment. The options stay in the price, up to the order.
 */
final class OptionOnAGroupPriceTest extends ActionIntegrationTestCase
{
    use OptionFixtures;

    private const PUBLIC_PRICE = 75.0;

    private const GROUP_PRICE = 60.0;

    private Customer $customer;

    private CustomerGroup $group;

    private Product $product;

    /** @var array<int, mixed> */
    private array $answers;

    protected function setUp(): void
    {
        parent::setUp();

        if (!interface_exists(CartLineSupplementProviderInterface::class)) {
            self::markTestSkipped('This core does not ask the modules what they add to a line.');
        }

        $this->customer = $this->factory->customer($this->factory->customerTitle());
        $this->group = $this->factory->customerGroup('option-pro');
        $this->product = $this->product(self::PUBLIC_PRICE);
        $this->factory->customerGroupProductPrice($this->group, $this->saleElementOf($this->product), $this->factory->currency(), self::GROUP_PRICE);
        $fixed = $this->optionOf($this->product, OptionInputType::Text, 10);
        $share = $this->optionOf($this->product, OptionInputType::Checkbox, percentage: 10);
        $this->answers = [$fixed->getId() => 'Anna', $share->getId() => true];

        $this->dispatcher->addListener(TheliaEvents::MODULE_DELIVERY_GET_POSTAGE, static function (DeliveryPostageEvent $event): void {
            $event->setValidModule(true);
            $event->setPostage(new OrderPostage(0.0, 0.0, 'VAT'));
            $event->stopPropagation();
        }, 512);
        $this->dispatcher->addListener(TheliaEvents::MODULE_PAY, static fn (OrderPaymentEvent $event) => $event->stopPropagation(), 512);
    }

    public function testTheOrderIsPlacedAtOnceWithTheOptions(): void
    {
        $this->moveTheCustomerTo($this->group);
        $cart = $this->cartOfTheCustomer();
        self::assertEqualsWithDelta(76.0, (float) $this->lineOf($cart)->getPrice(), 0.00001);

        self::assertSame([60.0, 10.0, 6.0], $this->pay($cart));
    }

    #[DataProvider('holders')]
    public function testAGroupChangedBeforeThePaymentIsToldOnceAndTheOptionsAreCharged(bool $heldBySession): void
    {
        $this->moveTheCustomerTo($this->group);
        $cart = $this->cartOfTheCustomer($heldBySession);
        $this->moveTheCustomerTo($this->factory->customerGroup('option-other'));

        try {
            $this->pay($cart);
            self::fail('The payment went through on the prices of the former group.');
        } catch (CartPricesChangedException) {
        }

        self::assertEqualsWithDelta(92.5, (float) $this->lineOf($cart)->getPrice(), 0.00001);
        self::assertSame([75.0, 10.0, 7.5], $this->pay($cart));
    }

    /**
     * @return iterable<string, array{bool}>
     */
    public static function holders(): iterable
    {
        yield 'the cart of a browser' => [true];
        yield 'the cart of an API client' => [false];
    }

    public function testTheOptionsPickedAsAVisitorStayAtTheSignIn(): void
    {
        $this->moveTheCustomerTo($this->group);
        $cart = $this->factory->cart();
        $this->session()->set(Session::SESSION_CART_ID_NAME, $cart->getId());
        $this->addToCart($cart, $this->product, $this->answers);
        self::assertEqualsWithDelta(92.5, (float) $this->lineOf($cart)->getPrice(), 0.00001);

        $this->dispatch(new CustomerLoginEvent($this->customer), TheliaEvents::CUSTOMER_LOGIN);

        $line = $this->lineOf($cart);
        self::assertEqualsWithDelta(76.0, (float) $line->getPrice(), 0.00001);
        self::assertSame([6.0, 10.0], $this->amountsOn($line), 'the cart lists the share of the new price');
    }

    public function testTheTierOfAPriceListIsPaidWithTheOptions(): void
    {
        $priceList = (new PriceList())->setCode('option-pro-tiers')->setCurrencyId($this->factory->currency()->getId())->setForEveryone(1);
        $priceList->save();
        (new PriceListItem())->setPriceListId($priceList->getId())->setProductSaleElementsId($this->saleElementOf($this->product)->getId())
            ->setMinQuantity(10)->setPrice('50')->save();
        $this->moveTheCustomerTo($this->factory->customerGroup('option-other'));

        self::assertSame([50.0, 10.0, 5.0], $this->pay($this->cartOfTheCustomer(quantity: 10)));
    }

    private function cartOfTheCustomer(bool $heldBySession = true, float $quantity = 1): Cart
    {
        $cart = $this->factory->cart($this->customer);
        $this->session()->set(Session::SESSION_CART_ID_NAME, $cart->getId());
        $this->addToCart($cart, $this->product, $this->answers, $quantity);
        $address = $this->factory->cartAddress($this->factory->address($this->customer));
        $cart
            ->setAddressDeliveryId($address->getId())
            ->setAddressInvoiceId($address->getId())
            ->setDeliveryModuleId(ModuleQuery::create()->findOneByCode('CustomDelivery')?->getId())
            ->setPaymentModuleId(ModuleQuery::create()->findOneByCode('Cheque')?->getId())
            ->setPostage('0')
            ->setPostageTax('0')
            ->save();

        if (!$heldBySession) {
            $this->session()->remove(Session::SESSION_CART_ID_NAME);
        }

        return $cart;
    }

    private function moveTheCustomerTo(CustomerGroup $group): void
    {
        $this->factory->assignCustomerGroup($this->customer, $group);
        $this->getService(SecurityContext::class)->setCustomerUser($this->customer);
        $this->forgetWhatWasRead();
        $this->getService('services_resetter')->reset();
    }

    /** The next call comes with another request. */
    private function forgetWhatWasRead(): void
    {
        CustomerTableMap::clearInstancePool();
        CartTableMap::clearInstancePool();
        CartItemTableMap::clearInstancePool();
    }

    /**
     * @return list<float> the untaxed price of each line of the order
     */
    private function pay(Cart $cart): array
    {
        // The line of an order names the line of the cart on its object alone, which the pool of a
        // request keeps: the test case turns that pool off.
        Propel::enableInstancePooling();
        $this->forgetWhatWasRead();
        $cart = CartQuery::create()->findPk($cart->getId());
        $order = $this->getService(CheckoutPaymentService::class)->payAndReturnOutcome(new OrderPaymentRequest(
            $cart,
            (int) $cart->getAddressDeliveryId(),
            (int) $cart->getAddressInvoiceId(),
            (int) $cart->getDeliveryModuleId(),
            (int) $cart->getPaymentModuleId(),
        ))->placedOrder;

        return array_map(
            static fn ($line): float => round((float) $line->getPrice(), 5),
            OrderProductQuery::create()->filterByOrderId($order->getId())->orderById()->find()->getData(),
        );
    }

    private function lineOf(Cart $cart): CartItem
    {
        CartItemTableMap::clearInstancePool();

        return CartItemQuery::create()->findOneByCartId($cart->getId());
    }

    /**
     * @return list<float>
     */
    private function amountsOn(CartItem $line): array
    {
        $amounts = array_map(
            static fn ($row): float => round((float) $row->getPrice(), 5),
            OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($line->getId())->find()->getData(),
        );
        sort($amounts);

        return $amounts;
    }

    private function session(): Session
    {
        return $this->getService('request_stack')->getMainRequest()->getSession();
    }
}
