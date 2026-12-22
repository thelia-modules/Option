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
use Option\Tests\Support\OptionFixtures;
use Option\Tests\Support\OrderFixtures;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Component\HttpFoundation\Request;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Core\Security\SecurityContext;
use Thelia\Domain\Quote\DTO\QuoteRequestInput;
use Thelia\Domain\Quote\Exception\QuoteRequestRefusedException;
use Thelia\Domain\Quote\QuoteFacade;
use Thelia\Model\Cart;
use Thelia\Model\CartItemQuery;
use Thelia\Model\ConfigQuery;
use Thelia\Model\Customer;
use Thelia\Model\Quote;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * A line of a quote has no room for an answer: the request is refused instead of losing it.
 */
final class QuoteOfACartWithOptionsTest extends ActionIntegrationTestCase
{
    use OptionFixtures;
    use OrderFixtures;

    private Customer $buyer;

    private Cart $cart;

    protected function setUp(): void
    {
        parent::setUp();

        if (!class_exists(QuoteFacade::class)) {
            self::markTestSkipped('This core has no quotes.');
        }

        ConfigQuery::write('quote_mode', 'alongside');
        $this->buyer = $this->factory->customer($this->factory->customerTitle());
        $this->getService(SecurityContext::class)->setCustomerUser($this->buyer);
        $this->cart = $this->cartReadyToOrder($this->buyer);
    }

    public function testACartWithoutOptionsIsQuoted(): void
    {
        $this->addToCart($this->cart, $this->product(50));

        self::assertNotNull($this->requestAQuote()->getId());
    }

    public function testTheRequestIsRefusedAndTheBuyerIsToldWhy(): void
    {
        $lineId = $this->addAnEngravedRing();

        try {
            $this->requestAQuote();
            self::fail('The quote lost the answer.');
        } catch (QuoteRequestRefusedException $refusal) {
            self::assertSame(QuoteRequestRefusedException::LINE_INVALID, $refusal->reason());
            self::assertSame([$lineId], $refusal->cartItemIds());
        }

        self::assertStringContainsString('A quote cannot hold the options of a product', implode(' ', $this->session()->getFlashBag()->get('error')));
        self::assertSame(1, CartItemQuery::create()->filterByCartId($this->cart->getId())->count(), 'the cart is left as it is');
    }

    #[TestWith(['application/json'])]
    #[TestWith(['application/ld+json'])]
    #[TestWith(['text/plain'])]
    public function testTheRequestOfAnApiClientIsRefusedForTheCartItNames(string $contentType): void
    {
        $lineId = $this->addAnEngravedRing();
        $this->session()->remove(Session::SESSION_CART_ID_NAME);
        $requests = $this->getService('request_stack');
        $requests->push(Request::create('/api/front/account/quotes', 'POST', server: ['CONTENT_TYPE' => $contentType], content: json_encode(['cartId' => $this->cart->getId()])));

        try {
            $this->requestAQuote();
            self::fail('The quote lost the answer.');
        } catch (QuoteRequestRefusedException $refusal) {
            self::assertSame([$lineId], $refusal->cartItemIds());
        } finally {
            $requests->pop();
        }
    }

    private function addAnEngravedRing(): int
    {
        $product = $this->product(50);
        $option = $this->optionOf($product, OptionInputType::Text, 10, required: true);

        return (int) $this->addToCart($this->cart, $product, [$option->getId() => 'Anna'])->getId();
    }

    private function requestAQuote(): Quote
    {
        return $this->getService(QuoteFacade::class)->requestFromCart($this->cart, $this->buyer, new QuoteRequestInput());
    }
}
