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
use Option\EventListeners\ProductUpdateListener;
use Option\Model\ProductAvailableOptionQuery;
use Option\Tests\Support\OptionFixtures;
use Thelia\Core\Event\Product\ProductCloneEvent;
use Thelia\Test\ActionIntegrationTestCase;

final class CopiedProductTest extends ActionIntegrationTestCase
{
    use OptionFixtures;

    public function testBothTheOriginalAndTheCopyTakeTheOption(): void
    {
        $original = $this->product(50);
        $copy = $this->product(50);
        $option = $this->optionOf($original, OptionInputType::Text);
        $event = new ProductCloneEvent('copy', 'en_US', $original);
        $event->setClonedProduct($copy);

        $this->getService(ProductUpdateListener::class)->cloneProductAvailableOption($event);

        foreach ([$original, $copy] as $product) {
            self::assertSame(
                [1],
                ProductAvailableOptionQuery::create()->filterByProductId($product->getId())->findOneByOptionId($option->getId())?->getOptionAddedBy(),
            );
        }
    }
}
