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

use Option\Enum\OptionInputType;
use Option\Enum\OptionPriceType;
use Option\Model\OptionChoice;
use Option\Model\OptionProduct;
use Option\Model\ProductAvailableOption;
use Option\Service\Front\SelectedOptionsStore;
use Thelia\Core\Event\Cart\CartEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Model\Cart;
use Thelia\Model\CartItem;
use Thelia\Model\Product;
use Thelia\Model\ProductSaleElements;
use Thelia\Model\ProductSaleElementsQuery;

/**
 * For a test case with a FixtureFactory in $factory: products, their options, and a cart.
 */
trait OptionFixtures
{
    private function product(float $price): Product
    {
        return $this->factory->product(
            $this->factory->category(),
            $this->factory->taxRule(),
            $this->factory->currency(),
            ['baseQuantity' => 100, 'basePrice' => $price],
        );
    }

    /**
     * @param array<string, float> $choices surcharge by title
     */
    private function optionOf(
        Product $product,
        OptionInputType $inputType,
        float $price = 0.0,
        bool $required = false,
        ?float $percentage = null,
        array $choices = [],
        string $title = 'Engraving',
    ): OptionProduct {
        $source = $this->factory->product($this->factory->category(), $this->factory->taxRule(), $this->factory->currency(), [
            'baseQuantity' => 100,
            'basePrice' => $price,
            'title' => $title,
            'locale' => 'en_US',
        ]);

        $option = (new OptionProduct())
            ->setProductId($source->getId())
            ->applyInputType($inputType)
            ->setIsRequired($required)
            ->setPriceType((null === $percentage ? OptionPriceType::Fixed : OptionPriceType::Percent)->value)
            ->setPercentage((string) ($percentage ?? 0));
        $option->save();

        $position = 0;
        foreach ($choices as $choiceTitle => $surcharge) {
            (new OptionChoice())
                ->setOptionId($option->getId())
                ->setPosition(++$position)
                ->setSurcharge((string) $surcharge)
                ->setLocale('en_US')
                ->setTitle($choiceTitle)
                ->save();
        }

        (new ProductAvailableOption())->setProductId($product->getId())->setOptionId($option->getId())->setOptionAddedBy('[1]')->save();

        return $option;
    }

    /**
     * @param array<int, mixed> $answers
     */
    private function addToCart(Cart $cart, Product $product, array $answers = [], float $quantity = 1): CartItem
    {
        $this->getService(SelectedOptionsStore::class)->set((int) $product->getId(), $answers);

        $event = (new CartEvent($cart))
            ->setProductId($product->getId())
            ->setProductSaleElementsId($this->saleElementOf($product)->getId())
            ->setQuantity($quantity)
            ->setNewness(true)
            ->setAppend(true);
        $this->dispatch($event, TheliaEvents::CART_ADDITEM);

        return $event->getCartItem();
    }

    private function saleElementOf(Product $product): ProductSaleElements
    {
        return ProductSaleElementsQuery::create()->filterByProductId($product->getId())->findOneByIsDefault(true);
    }
}
