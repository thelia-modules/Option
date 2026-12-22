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

use Option\Service\CartItemCustomizationOptionHandler;
use Propel\Runtime\Propel;
use Thelia\Domain\Cart\CartFacade;
use Thelia\Domain\Cart\DTO\CartItemUpdateQuantityDTO;
use Thelia\Domain\Cart\Exception\InvalidCartException;
use Thelia\Model\CartItem;
use Thelia\Model\Map\CartTableMap;

/**
 * Changes the options of a line already in the cart.
 */
final readonly class CartItemOptionsEditor
{
    public function __construct(
        private OptionSelectionValidator $validator,
        private SelectedOptionsStore $selectedOptions,
        private CartItemCustomizationOptionHandler $handler,
        private OptionCartItemService $optionCartItemService,
        private CartFacade $cartFacade,
        private CartOptionRows $cartOptionRows,
        private UnpaidOrderOfCart $unpaidOrder,
    ) {
    }

    /**
     * A line the shop set the price of, a gift or a quote, keeps the options it has.
     */
    public function isEditable(CartItem $cartItem): bool
    {
        if (1 === (int) $cartItem->getIsOffered()) {
            return false;
        }

        if (method_exists($cartItem, 'getQuoteItemId') && null !== $cartItem->getQuoteItemId()) {
            return false;
        }

        $cart = $cartItem->getCart();

        return !method_exists($cart, 'getOrderApprovalRequestId') || null === $cart->getOrderApprovalRequestId();
    }

    /**
     * @param array<int|string, mixed> $answers answer by option id
     *
     * @throws InvalidCartException when an answer is refused: the line keeps the options it had
     */
    public function replace(CartItem $cartItem, array $answers): void
    {
        $productId = (int) $cartItem->getProductId();
        $this->selectedOptions->set($productId, $answers);
        $errors = $this->validator->errorsFor($productId, $this->selectedOptions->forProduct($productId));

        if ([] !== $errors) {
            throw new InvalidCartException(implode(' ', $errors));
        }

        $connection = Propel::getWriteConnection(CartTableMap::DATABASE_NAME);
        $connection->beginTransaction();

        try {
            $this->cartOptionRows->delete((int) $cartItem->getId());
            $this->handler->updateCustomizationOptionOnCartItem($cartItem);
            $this->optionCartItemService->reconcileCartItemPrice($cartItem);

            // The quantity it already has: what follows a change of the cart (promotions,
            // coupons, postage) follows this one too.
            $this->cartFacade->updateItemQuantity(new CartItemUpdateQuantityDTO(
                $cartItem->getCart(),
                (int) $cartItem->getId(),
                (float) $cartItem->getQuantity(),
            ));

            $this->unpaidOrder->forget((int) $cartItem->getCartId());

            $connection->commit();
        } catch (\Throwable $throwable) {
            $connection->rollBack();

            throw $throwable;
        }
    }
}
