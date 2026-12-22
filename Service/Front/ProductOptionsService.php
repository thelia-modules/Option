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
use Option\Model\OptionProduct;
use Option\Service\OptionPricer;
use Option\Service\OptionService;
use Symfony\Component\HttpFoundation\RequestStack;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Model\Currency;
use Thelia\Model\Lang;
use Thelia\Model\Product;
use Thelia\Model\ProductQuery;
use Thelia\Model\ProductSaleElements;
use Thelia\Model\ProductSaleElementsQuery;

/**
 * Rows of the paid options a front page shows for a product.
 *
 * The list comes from OptionService::getProductAvailableOptions(), which dispatches
 * CheckOptionEvent: a module that invalidates an option for this visitor is honoured
 * here the same way it is in the cart.
 */
final readonly class ProductOptionsService
{
    public function __construct(
        private OptionService $optionService,
        private RequestStack $requestStack,
        private OptionPricer $optionPricer,
    ) {
    }

    /**
     * @return list<array{id: int, ref: string, title: ?string, chapo: ?string, price: float, promoPrice: float, promo: bool, customizable: bool, inputType: string, required: bool, priceType: string, percentage: float, currency: string, choices: list<array{id: int, title: string, surcharge: float}>}>
     */
    public function forProduct(int $productId): array
    {
        if ($productId <= 0) {
            return [];
        }

        $product = ProductQuery::create()->findPk($productId);

        if (!$product instanceof Product) {
            return [];
        }

        $locale = $this->currentLocale();
        $rows = [];

        foreach ($this->optionService->getProductAvailableOptions($product) ?? [] as $optionProduct) {
            $row = $this->row($optionProduct, $locale);

            if (null !== $row) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    /**
     * @return array{id: int, ref: string, title: ?string, chapo: ?string, price: float, promoPrice: float, promo: bool, customizable: bool, inputType: string, required: bool, priceType: string, percentage: float, currency: string, choices: list<array{id: int, title: string, surcharge: float}>}|null
     */
    private function row(mixed $optionProduct, string $locale): ?array
    {
        if (!$optionProduct instanceof OptionProduct) {
            return null;
        }

        // Read through the query rather than OptionProduct::getProduct(): the generated
        // getter is typed non-nullable while it resolves a foreign key, so a row pointing
        // at a deleted product would slip past a guard the analyser folds away.
        $option = ProductQuery::create()->findPk($optionProduct->getProductId());

        // An option whose product is gone, or that the merchant unpublished, has no
        // business on a shop page: skip the row rather than render a nameless line.
        if (!$option instanceof Product || !$option->getVisible()) {
            return null;
        }

        // Product::getDefaultSaleElements() declares a non-nullable return type on a
        // findOne(): an option without a default sale element makes the core throw
        // inside its own getter, where no caller can guard. The sale element is read
        // here instead, and a missing one drops the row.
        $defaultPse = ProductSaleElementsQuery::create()
            ->filterByProductId($option->getId())
            ->filterByIsDefault(true)
            ->findOne();

        if (!$defaultPse instanceof ProductSaleElements) {
            return null;
        }

        $option->setLocale($locale);
        $inputType = $optionProduct->resolveInputType();
        $currency = $this->currentCurrency();
        $choices = [];

        if (OptionInputType::Choice === $inputType) {
            foreach ($optionProduct->choicesInOrder() as $choice) {
                $choices[] = [
                    'id' => (int) $choice->getId(),
                    'title' => $choice->titleIn($locale),
                    'surcharge' => $this->optionPricer->displayedChoiceSurcharge($optionProduct, (float) $choice->getSurcharge(), $currency),
                ];
            }

            // A list the merchant has not filled in yet offers nothing to answer with, and would
            // block every sale of the product if it were mandatory.
            if ([] === $choices) {
                return null;
            }
        }

        return [
            'id' => (int) $optionProduct->getId(),
            'ref' => (string) $option->getRef(),
            'title' => $option->getTitle(),
            'chapo' => $option->getChapo(),
            'price' => (float) $this->optionService->getOptionTaxedPrice($option),
            'promoPrice' => (float) $this->optionService->getOptionTaxedPrice($option, true),
            'promo' => (bool) $defaultPse->getPromo(),
            'customizable' => OptionInputType::Checkbox !== $inputType,
            'inputType' => $inputType->value,
            'required' => (bool) $optionProduct->getIsRequired(),
            'priceType' => $optionProduct->resolvePriceType()->value,
            'percentage' => (float) $optionProduct->getPercentage(),
            'currency' => (string) $currency->getCode(),
            'choices' => $choices,
        ];
    }

    private function currentLocale(): string
    {
        return $this->currentSession()?->getLang()?->getLocale() ?? Lang::getDefaultLanguage()->getLocale();
    }

    private function currentCurrency(): Currency
    {
        return $this->currentSession()?->getCurrency() ?? Currency::getDefaultCurrency();
    }

    private function currentSession(): ?Session
    {
        // getSession() throws when nothing set one, which a stateless API call never does.
        $request = $this->requestStack->getCurrentRequest();
        $session = $request?->hasSession() ? $request->getSession() : null;

        return $session instanceof Session ? $session : null;
    }
}
