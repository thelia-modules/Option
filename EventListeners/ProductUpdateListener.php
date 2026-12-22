<?php

declare(strict_types=1);

namespace Option\EventListeners;

use JsonException;
use Option\Model\ProductAvailableOptionQuery;
use Option\Service\OptionProductService;
use Propel\Runtime\Exception\PropelException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Thelia\Core\Event\Product\ProductAddCategoryEvent;
use Thelia\Core\Event\Product\ProductCloneEvent;
use Thelia\Core\Event\Product\ProductDeleteCategoryEvent;
use Thelia\Core\Event\Product\ProductSetTemplateEvent;
use Thelia\Core\Event\TheliaEvents;
use Thelia\Model\CategoryQuery;
use Thelia\Model\TemplateQuery;

class ProductUpdateListener implements EventSubscriberInterface
{
    private OptionProductService $optionProductService;

    public function __construct(OptionProductService $optionProductService)
    {
        $this->optionProductService = $optionProductService;
    }

    /**
     * @throws PropelException|JsonException
     */
    public function updateAddingCategoryOnProduct(ProductAddCategoryEvent $event): void
    {
        $product = $event->getProduct();
        $categoryId = $event->getCategoryId();
        $category = CategoryQuery::create()->findPk($categoryId);
        $categoryOptions = $category->getCategoryAvailableOptions();
        foreach ($categoryOptions as $categoryOption) {
            $this->optionProductService->setOptionOnProduct($product->getId(), $categoryOption->getOptionId(),
                OptionProductService::ADDED_BY_CATEGORY);
        }
    }

    /**
     * When deleting a category on a product, it also deletes the options linked to the product by that category.
     * Takes in consideration that an option can be added to the product by another of its categories.
     *
     * @throws PropelException
     */
    public function updateRemovingCategory(ProductDeleteCategoryEvent $event)
    {
        $product = $event->getProduct();
        $removedCategory = CategoryQuery::create()->findPk($event->getCategoryId());
        $remainingCategories = $product->getCategories();
        unset($remainingCategories[array_search($removedCategory, $remainingCategories->toArray(), true)]);

        $remainingCategoriesOptions = [];
        foreach ($remainingCategories as $remainingCategory) {
            $remainingCategoriesOptions[] = $remainingCategory->getCategoryAvailableOptions();
        }
        $remainingOptionIds = [];
        foreach ($remainingCategoriesOptions[0] as $remainingCategoriesOption) {
            if (!in_array($remainingCategoriesOption->getOptionId(), $remainingOptionIds, true)) {
                $remainingOptionIds[] = $remainingCategoriesOption->getOptionId();
            }
        }
        $removedCategoryOptions = $removedCategory->getCategoryAvailableOptions();
        foreach ($removedCategoryOptions as $categoryOption) {
            if (!in_array($categoryOption->getOptionId(), $remainingOptionIds, true)) {
                $this->optionProductService->deleteOptionOnProduct($categoryOption->getOptionId(), $product->getId(),
                    OptionProductService::ADDED_BY_CATEGORY);
            }
        }
    }

    /**
     * @throws PropelException|JsonException
     */
    public function updateWithTemplateOptions(ProductSetTemplateEvent $event): void
    {
        $product = $event->getProduct();
        $productOptions = $product->getProductAvailableOptions();
        $template = TemplateQuery::create()->findPk($event->getTemplateId());
        // Taking one off to put it back would withdraw it from the carts that hold it.
        $keptOptionIds = $template?->getTemplateAvailableOptions()->getColumnValues('OptionId') ?? [];

        if ($productOptions) {
            foreach ($productOptions as $productOption) {
                if (!in_array($productOption->getOptionId(), $keptOptionIds, true)
                    && in_array(OptionProductService::ADDED_BY_TEMPLATE, $productOption->getOptionAddedBy(), true)) {
                    $this->optionProductService->deleteOptionOnProduct($productOption->getOptionId(), $product->getId
                    (), OptionProductService::ADDED_BY_TEMPLATE);
                }
            }
        }

        if (!$template) {
            return;
        }

        $templateOptions = $template->getTemplateAvailableOptions();
        foreach ($templateOptions as $templateOption) {
            $this->optionProductService->setOptionOnProduct($product->getId(), $templateOption->getOptionId(), OptionProductService::ADDED_BY_TEMPLATE);
        }
    }

    public function cloneProductAvailableOption(ProductCloneEvent $event): void
    {
        // Copied, not handed over: the original keeps its options.
        foreach ($event->getOriginalProduct()->getProductAvailableOptions() as $productAvailableOption) {
            ProductAvailableOptionQuery::create()
                ->filterByProductId($event->getClonedProduct()->getId())
                ->filterByOptionId($productAvailableOption->getOptionId())
                ->findOneOrCreate()
                ->setOptionAddedBy(json_encode($productAvailableOption->getOptionAddedBy(), JSON_THROW_ON_ERROR))
                ->save();
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            TheliaEvents::PRODUCT_ADD_CATEGORY => ['updateAddingCategoryOnProduct', 50],
            TheliaEvents::PRODUCT_SET_TEMPLATE => ['updateWithTemplateOptions', 50],
            TheliaEvents::PRODUCT_REMOVE_CATEGORY => ['updateRemovingCategory', 50],
            TheliaEvents::PRODUCT_CLONE => ['cloneProductAvailableOption', 50]
        ];
    }
}