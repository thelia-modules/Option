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

use Option\Enum\OptionInputType;
use Option\Model\OptionCartItemOrderProduct;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Service\OptionLineResolver;
use Symfony\Component\HttpFoundation\RequestStack;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Model\CartItemQuery;
use Thelia\Model\Currency;
use Thelia\Model\Lang;
use Thelia\Model\OrderProductQuery;

/**
 * What option_cart_item_order_product holds about a line the front is about to show.
 *
 * The single place that reads that table for the front office, because its three foreign
 * keys mean three different things and mixing them up is silent:
 *
 *  - cart_item_option_id     the cart line the option is attached to
 *  - order_product_id        the order line the option is attached to
 *  - option_order_product_id the order line the option BECAME, once the order was placed
 *
 * The prices differ in meaning too. In a cart, OptionCartItemService adds every option to
 * cart_item.price, so what this returns is a breakdown of a total already charged. In an
 * order, OptionOrderProductService gives each option its own order line and subtracts it
 * from the host line, so the same figures are a cross-reference, not a breakdown. Callers
 * have to say which, and the templates label them differently.
 *
 * They differ in tax, too, and that is why each caller states which price it wants. A cart
 * card prices a line with CartItem::getTaxedPrice(), an order card prints order_product's
 * own price, which is untaxed. An option quoted on the wrong basis does not merely look
 * odd: it stops adding up to the total shown beside it.
 *
 * What is returned is the amount for the whole line, option price times the quantity of
 * the line it hangs on — an option is bought once per unit, never once per order. The
 * quantity travels with it so the template can say so: the cards beside it print a unit
 * price, and a line amount presented as if it were one would mislead. So does the code of
 * the currency the amount is in, the cart's or the order's.
 *
 * An order line is named from what the order froze, never from the catalogue: the option
 * a customer bought stays on their order after the merchant renames or deletes it.
 */
final readonly class AttachedOptionsService
{
    public function __construct(
        private RequestStack $requestStack,
        private OptionLineResolver $optionLineResolver,
    ) {
    }

    /**
     * Options attached to a cart line.
     *
     * @return list<array{id: int, title: string, value: ?string, price: float, quantity: int, currency: string, fileId: ?int, fileToken: ?string}>
     */
    public function forCartItem(int $cartItemId): array
    {
        if ($cartItemId <= 0) {
            return [];
        }

        $cartItem = CartItemQuery::create()->findPk($cartItemId);

        // Read from the cart line rather than from the snapshot the option row keeps:
        // that one is written when the option is attached and never again, so it lies as
        // soon as the customer changes the quantity.
        $quantity = (int) ($cartItem?->getQuantity() ?? 1);

        // Taxed: the cart cards beside these figures are priced with getTaxedPrice().
        return $this->rows(
            OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($cartItemId)->find(),
            taxed: true,
            quantity: $quantity,
            currency: $cartItem?->getCart()?->getCurrency()?->getCode(),
            frozen: false,
        );
    }

    /**
     * Options attached to an order line, read from the line they were bought under.
     *
     * @return list<array{id: int, title: string, value: ?string, price: float, quantity: int, currency: string, fileId: ?int, fileToken: ?string}>
     */
    public function forHostOrderProduct(int $orderProductId): array
    {
        if ($orderProductId <= 0) {
            return [];
        }

        $orderProduct = OrderProductQuery::create()->findPk($orderProductId);

        // An option line is created with the quantity of the line it hangs on, so the
        // host is the one source both agree with.
        $quantity = (int) ($orderProduct?->getQuantity() ?? 1);

        // Untaxed: an order card prints order_product.price, and the subtotal under the
        // list is the sum of those. Quoting the taxed figure here would show an option
        // the customer could not find in any total on the page.
        return $this->rows(
            OptionCartItemOrderProductQuery::create()->filterByOrderProductId($orderProductId)->find(),
            taxed: false,
            quantity: $quantity,
            currency: $orderProduct?->getOrder()?->getCurrency()?->getCode(),
            frozen: true,
        );
    }

    /**
     * What the customer answered to the option an order line was made from, for a document
     * that prints that line. Null for a line that is no option, or that asked nothing.
     */
    public function valueOfOptionLine(int $optionOrderProductId, ?string $locale = null): ?string
    {
        $optionLine = $optionOrderProductId <= 0
            ? null
            : OptionCartItemOrderProductQuery::create()->findOneByOptionOrderProductId($optionOrderProductId);

        return null === $optionLine ? null : $this->customizationValue($optionLine, $locale ?? $this->currentLocale());
    }

    /**
     * @param iterable<OptionCartItemOrderProduct> $attached
     *
     * @return list<array{id: int, title: string, value: ?string, price: float, quantity: int, currency: string, fileId: ?int, fileToken: ?string}>
     */
    private function rows(iterable $attached, bool $taxed, int $quantity, ?string $currency, bool $frozen): array
    {
        $locale = $this->currentLocale();
        $quantity = max(1, $quantity);
        $currency ??= Currency::getDefaultCurrency()->getCode();
        $rows = [];

        foreach ($attached as $optionLine) {
            $row = $this->row($optionLine, $locale, $taxed, $quantity, $currency, $frozen);

            if (null !== $row) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    /**
     * @return array{id: int, title: string, value: ?string, price: float, quantity: int, currency: string, fileId: ?int, fileToken: ?string}|null
     */
    private function row(OptionCartItemOrderProduct $optionLine, string $locale, bool $taxed, int $quantity, string $currency, bool $frozen): ?array
    {
        $resolved = $this->optionLineResolver->resolve($optionLine);
        $title = $frozen ? $this->frozenTitle($optionLine) : null;

        if (null === $title && null !== $resolved) {
            $product = $resolved->product;
            $product->setLocale($locale);
            $title = (string) ($product->getTitle() ?: $product->getRef());
        }

        $title ??= OptionAnswer::optionTitle($optionLine);

        // A nameless line under a product helps nobody: an option the merchant removed
        // from the catalogue, picked before its title was kept, has nothing left to name it.
        if (null === $title) {
            return null;
        }

        return [
            'id' => (int) $resolved?->optionProduct->getId(),
            'title' => $title,
            'value' => $this->customizationValue($optionLine, $locale),
            // A DECIMAL column comes back as a string. Multiplied here rather than in the
            // template: the amount and the quantity it covers must not be able to drift.
            'price' => (float) ($taxed ? $optionLine->getTaxedPrice() : $optionLine->getPrice()) * $quantity,
            'quantity' => $quantity,
            'currency' => $currency,
            'fileId' => $optionLine->getOptionFileId(),
            'fileToken' => null === $optionLine->getOptionFileId() ? null : (OptionAnswer::data($optionLine)['file'] ?? null),
        ];
    }

    /**
     * The title the order line the option became was given when the order was placed
     * (OptionOrderProductService), which no later catalogue change touches.
     */
    private function frozenTitle(OptionCartItemOrderProduct $optionLine): ?string
    {
        $optionOrderProductId = $optionLine->getOptionOrderProductId();

        if (null === $optionOrderProductId) {
            return null;
        }

        $title = trim((string) OrderProductQuery::create()->findPk($optionOrderProductId)?->getTitle());

        return '' === $title ? null : $title;
    }

    /**
     * What the visitor answered, as OptionAnswer::toRow() keeps it: a date is written in the
     * language it is read in, anything else is shown as it was kept.
     */
    private function customizationValue(OptionCartItemOrderProduct $optionLine, string $locale): ?string
    {
        $data = OptionAnswer::data($optionLine);
        $value = $data['value'] ?? null;

        if (!\is_scalar($value) || '' === $value = trim((string) $value)) {
            return null;
        }

        if (OptionInputType::Date->value !== ($data['type'] ?? null)) {
            return $value;
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value, new \DateTimeZone('UTC'));
        $formatted = false === $date ? false : (new \IntlDateFormatter($locale, \IntlDateFormatter::LONG, \IntlDateFormatter::NONE, 'UTC'))->format($date);

        return false === $formatted ? $value : $formatted;
    }

    private function currentLocale(): string
    {
        // getSession() throws when nothing set one, which a request outside a browser
        // session never does.
        $request = $this->requestStack->getCurrentRequest();
        $session = $request?->hasSession() ? $request->getSession() : null;

        if ($session instanceof Session) {
            return $session->getLang()?->getLocale() ?? Lang::getDefaultLanguage()->getLocale();
        }

        return Lang::getDefaultLanguage()->getLocale();
    }
}
