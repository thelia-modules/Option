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

use Option\Model\OptionCartItemOrderProductQuery;
use Symfony\Component\HttpFoundation\RequestStack;
use Thelia\Model\CartItem;

/**
 * The answers of the lines just removed from the cart, for a theme that lets the customer
 * put a line back.
 */
final readonly class RemovedLineOptions
{
    private const SESSION_KEY = 'option.removed_lines';

    private const KEPT_LINES = 5;

    public function __construct(
        private RequestStack $requestStack,
    ) {
    }

    public function remember(CartItem $cartItem): void
    {
        $request = $this->requestStack->getCurrentRequest();

        if (true !== $request?->hasSession()) {
            return;
        }

        $answers = $this->answersOf((int) $cartItem->getId());

        if ([] === $answers) {
            return;
        }

        $session = $request->getSession();
        $lines = $session->get(self::SESSION_KEY, []);
        $lines[(int) $cartItem->getId()] = ['product' => (int) $cartItem->getProductId(), 'answers' => $answers];

        $session->set(self::SESSION_KEY, \array_slice($lines, -self::KEPT_LINES, null, true));
    }

    /**
     * @return array<int, true|string>|null
     */
    public function recall(int $cartItemId, int $productId): ?array
    {
        $request = $this->requestStack->getCurrentRequest();
        $line = true === $request?->hasSession() ? ($request->getSession()->get(self::SESSION_KEY, [])[$cartItemId] ?? null) : null;

        return null !== $line && $line['product'] === $productId ? $line['answers'] : null;
    }

    /**
     * @return array<int, true|string> answer by option id, without those the option no longer asks for
     */
    public function answersOf(int $cartItemId): array
    {
        return array_filter($this->rowsOf($cartItemId), static fn (true|string|null $answer): bool => null !== $answer);
    }

    /**
     * @return list<int> the options whose question changed since they were answered on this line
     */
    public function outdatedOptionsOf(int $cartItemId): array
    {
        return array_keys($this->rowsOf($cartItemId), null, true);
    }

    /**
     * @return array<int, true|string|null> null for an answer the option no longer asks for
     */
    private function rowsOf(int $cartItemId): array
    {
        $answers = [];

        foreach (OptionCartItemOrderProductQuery::create()->filterByCartItemOptionId($cartItemId)->joinWithProductAvailableOption()->find() as $row) {
            $option = $row->getProductAvailableOption()->getOptionProduct();
            $answers[(int) $option->getId()] = OptionAnswer::currentFromRow($row, $option);
        }

        return $answers;
    }
}
