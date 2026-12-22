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
namespace Option\Tests\Support;

use Propel\Runtime\Propel;
use Thelia\Core\Event\Delivery\DeliveryPostageEvent;
use Thelia\Core\Event\Order\OrderPaymentEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Domain\Checkout\DTO\OrderPaymentRequest;
use Thelia\Domain\Checkout\Service\CheckoutPaymentService;
use Thelia\Model\Cart;
use Thelia\Model\CartQuery;
use Thelia\Model\Customer;
use Thelia\Model\Map\CartItemTableMap;
use Thelia\Model\Map\CartTableMap;
use Thelia\Model\Map\CustomerTableMap;
use Thelia\Model\ModuleQuery;
use Thelia\Model\Order;
use Thelia\Model\OrderPostage;
use Thelia\Model\OrderProductQuery;

/**
 * For an ActionIntegrationTestCase: a cart ready to be ordered, and its payment.
 */
trait OrderFixtures
{
    /** A free delivery, and a payment that answers nothing: the order stays unpaid. */
    private function stubTheDeliveryAndThePayment(): void
    {
        $this->dispatcher->addListener(TheliaEvents::MODULE_DELIVERY_GET_POSTAGE, static function (DeliveryPostageEvent $event): void {
            $event->setValidModule(true);
            $event->setPostage(new OrderPostage(0.0, 0.0, 'VAT'));
            $event->stopPropagation();
        }, 512);
        $this->dispatcher->addListener(TheliaEvents::MODULE_PAY, static fn (OrderPaymentEvent $event) => $event->stopPropagation(), 512);
    }

    private function cartReadyToOrder(Customer $customer): Cart
    {
        $cart = $this->factory->cart($customer);
        $this->session()->set(Session::SESSION_CART_ID_NAME, $cart->getId());
        $address = $this->factory->cartAddress($this->factory->address($customer));
        $cart
            ->setAddressDeliveryId($address->getId())
            ->setAddressInvoiceId($address->getId())
            ->setDeliveryModuleId(ModuleQuery::create()->findOneByCode('CustomDelivery')?->getId())
            ->setPaymentModuleId(ModuleQuery::create()->findOneByCode('Cheque')?->getId())
            ->setPostage('0')
            ->setPostageTax('0')
            ->save();

        return $cart;
    }

    private function placeOrder(Cart $cart): Order
    {
        // The line of an order names the line of the cart on its object alone, which the pool of a
        // request keeps: the test case turns that pool off.
        Propel::enableInstancePooling();
        $this->forgetWhatWasRead();
        $cart = CartQuery::create()->findPk($cart->getId());

        return $this->getService(CheckoutPaymentService::class)->payAndReturnOutcome(new OrderPaymentRequest(
            $cart,
            (int) $cart->getAddressDeliveryId(),
            (int) $cart->getAddressInvoiceId(),
            (int) $cart->getDeliveryModuleId(),
            (int) $cart->getPaymentModuleId(),
        ))->placedOrder;
    }

    /**
     * @return list<float> the untaxed price of each line of the order
     */
    private function pricesOf(Order $order): array
    {
        return array_map(
            static fn ($line): float => round((float) $line->getPrice(), 5),
            OrderProductQuery::create()->filterByOrderId($order->getId())->orderById()->find()->getData(),
        );
    }

    /** The next call comes with another request. */
    private function forgetWhatWasRead(): void
    {
        CustomerTableMap::clearInstancePool();
        CartTableMap::clearInstancePool();
        CartItemTableMap::clearInstancePool();
    }

    private function session(): Session
    {
        return $this->getService('request_stack')->getMainRequest()->getSession();
    }
}
