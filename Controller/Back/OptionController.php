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

namespace Option\Controller\Back;

use Option\Enum\OptionInputType;
use Option\Form\OptionBehaviourForm;
use Option\Form\OptionCreationForm;
use Option\Form\OptionFileSettingsForm;
use Option\Form\OptionModificationForm;
use Option\Model\OptionChoice;
use Option\Model\OptionProductQuery;
use Option\Option;
use Option\Service\Back\OptionBehaviourUpdater;
use Option\Service\File\OptionFilePolicy;
use Option\Service\OptionService;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\FlashBagAwareSessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Controller\Admin\BaseAdminController;
use Thelia\Core\HttpFoundation\JsonResponse;
use Thelia\Core\HttpFoundation\Request;
use Thelia\Core\Security\AccessManager;
use Thelia\Core\Security\Exception\TokenAuthenticationException;
use Thelia\Core\Security\Resource\AdminResources;
use Thelia\Core\Translation\Translator;
use Thelia\Domain\Taxation\TaxEngine\Calculator;
use Thelia\Form\BaseForm;
use Thelia\Form\Exception\FormValidationException;
use Thelia\Model\Country;
use Thelia\Model\CurrencyQuery;
use Thelia\Model\ProductPriceQuery;
use Thelia\Model\ProductQuery;
use Thelia\Model\TaxRuleQuery;
use Thelia\Tools\TokenProvider;

#[Route('/admin/option', name: 'admin_option')]
class OptionController extends BaseAdminController
{
    #[Route('/create', name: '_create_option', methods: 'POST')]
    public function createOption(
        OptionService $optionService,
        Translator $translator,
    ): Response {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Option', AccessManager::CREATE)) {
            return $response;
        }

        $creationForm = $this->createForm(OptionCreationForm::class);

        try {
            $optionService->createOption($this->validateForm($creationForm, 'POST'));

            return $this->generateSuccessRedirect($creationForm);
        } catch (FormValidationException $ex) {
            $errorMessage = $this->createStandardFormValidationErrorMessage($ex);
        } catch (\Exception $ex) {
            $errorMessage = $ex->getMessage();
        }

        $this->refuse(
            $translator->trans('Option creation', [], Option::DOMAIN_NAME),
            $errorMessage,
            $creationForm,
            $ex
        );

        return $this->generateErrorRedirect($creationForm);
    }

    /**
     * @throws PropelException
     */
    #[Route('/update', name: '_update_option_view', methods: 'GET')]
    public function updateOptionView(Request $request): Response
    {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Option', AccessManager::UPDATE)) {
            return $response;
        }

        if (!$optionId = $request->query->get('option_id')) {
            return $this->pageNotFound();
        }

        // Only option-products may be edited through this screen.
        if (null === $optionProduct = OptionProductQuery::create()->filterByProductId((int) $optionId)->findOne()) {
            return $this->pageNotFound();
        }

        if (!$product = ProductQuery::create()->findPk((int) $optionId)) {
            return $this->pageNotFound();
        }

        $locale = $this->getCurrentEditionLocale();
        $product->setLocale($locale);

        $productPrice = ProductPriceQuery::create()
            ->filterByProductSaleElements($product->getDefaultSaleElements())
            ->orderByCurrencyId(Criteria::ASC)
            ->findOne();

        $defaultCurrency = CurrencyQuery::create()->filterByByDefault(1)->findOne();

        return $this->render(
            'edit/option-update',
            [
                'option_id' => (int) $optionId,
                'form' => $this->createForm(OptionModificationForm::class)->createView()->getView(),
                'locale' => $locale,
                'option' => [
                    'id' => $product->getId(),
                    'ref' => $product->getRef(),
                    'title' => $product->getTitle(),
                    'description' => $product->getDescription(),
                    'chapo' => $product->getChapo(),
                    'postscriptum' => $product->getPostscriptum(),
                    'visible' => (bool) $product->getVisible(),
                    'virtual' => (bool) $product->getVirtual(),
                    'defaultCategory' => $product->getDefaultCategoryId(),
                    // Current brand: submitted back unchanged so saving the General tab does
                    // not wipe the product's brand association (setBrandId is applied on update).
                    'brandId' => $product->getBrandId(),
                ],
                'behaviour' => [
                    'inputType' => $optionProduct->resolveInputType()->value,
                    'required' => (bool) $optionProduct->getIsRequired(),
                    'priceType' => $optionProduct->resolvePriceType()->value,
                    'percentage' => (float) $optionProduct->getPercentage(),
                    'choices' => array_map(
                        static fn (OptionChoice $choice): array => [
                            'id' => (int) $choice->getId(),
                            'title' => $choice->titleWrittenIn($locale),
                            'fallback' => $choice->titleIn($locale),
                            'surcharge' => (float) $choice->getSurcharge(),
                        ],
                        $optionProduct->choicesInOrder(),
                    ),
                ],
                'behaviour_form' => $this->createForm(OptionBehaviourForm::class)->createView()->getView(),
                'input_types' => OptionInputType::cases(),
                'price' => null !== $productPrice ? (float) $productPrice->getPrice() : null,
                'currency_symbol' => null !== $defaultCurrency ? $defaultCurrency->getSymbol() : '',
            ]
        );
    }

    #[Route('/update', name: '_update_option_process', methods: 'POST')]
    public function updateOptionProcess(
        TranslatorInterface $translator,
        OptionService $optionService,
    ): Response {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Option', AccessManager::UPDATE)) {
            return $response;
        }

        $changeForm = $this->createForm(OptionModificationForm::class);

        try {
            $form = $this->validateForm($changeForm, 'POST');

            // Only option-products may be updated through this screen: reject a forged id
            // pointing at any other catalog product.
            if (null === OptionProductQuery::create()->filterByProductId((int) $form->get('id')->getData())->findOne()) {
                return $this->pageNotFound();
            }

            $optionService->updateOption($form);

            return $this->generateSuccessRedirect($changeForm);
        } catch (FormValidationException $ex) {
            $errorMessage = $this->createStandardFormValidationErrorMessage($ex);
        } catch (\Exception $ex) {
            $errorMessage = $ex->getMessage();
        }

        $this->refuse(
            $translator->trans('Option modification', [], Option::DOMAIN_NAME),
            $errorMessage,
            $changeForm,
            $ex
        );

        return $this->generateErrorRedirect($changeForm);
    }

    #[Route('/behaviour', name: '_update_behaviour', methods: 'POST')]
    public function updateBehaviour(
        TranslatorInterface $translator,
        OptionBehaviourUpdater $behaviourUpdater,
    ): Response {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Option', AccessManager::UPDATE)) {
            return $response;
        }

        $behaviourForm = $this->createForm(OptionBehaviourForm::class);

        try {
            $data = $this->validateForm($behaviourForm, 'POST')->getData();
            $optionProduct = OptionProductQuery::create()->filterByProductId((int) $data['id'])->findOne();

            if (null === $optionProduct) {
                return $this->pageNotFound();
            }

            $behaviourUpdater->update($optionProduct, $data);

            return $this->generateSuccessRedirect($behaviourForm);
        } catch (FormValidationException $ex) {
            $errorMessage = $this->createStandardFormValidationErrorMessage($ex);
        } catch (\Exception $ex) {
            $errorMessage = $ex->getMessage();
        }

        $this->refuse(
            $translator->trans('Option modification', [], Option::DOMAIN_NAME),
            $errorMessage,
            $behaviourForm,
            $ex
        );

        return $this->generateErrorRedirect($behaviourForm);
    }

    #[Route('/file-settings', name: '_update_file_settings', methods: 'POST')]
    public function updateFileSettings(TranslatorInterface $translator): Response
    {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Option', AccessManager::UPDATE)) {
            return $response;
        }

        $settingsForm = $this->createForm(OptionFileSettingsForm::class);

        try {
            $data = $this->validateForm($settingsForm, 'POST')->getData();

            Option::setConfigValue(OptionFilePolicy::CONFIG_EXTENSIONS, implode(',', OptionFilePolicy::parse($data['extensions'])));
            Option::setConfigValue(OptionFilePolicy::CONFIG_MAX_SIZE, (string) $data['max_size']);
            Option::setConfigValue(OptionFilePolicy::CONFIG_MAX_UNUSED_VOLUME, (string) $data['max_unused_volume']);
            Option::setConfigValue(OptionFilePolicy::CONFIG_MAX_SENDER_VOLUME, (string) $data['max_sender_volume']);

            return $this->generateSuccessRedirect($settingsForm);
        } catch (FormValidationException $ex) {
            $this->refuse(
                $translator->trans('Attached files', [], Option::DOMAIN_NAME),
                $this->createStandardFormValidationErrorMessage($ex),
                $settingsForm,
                $ex
            );
        }

        return $this->generateErrorRedirect($settingsForm);
    }

    /**
     * @throws TokenAuthenticationException
     */
    #[Route('/delete', name: '_delete_option', methods: 'POST')]
    public function deleteOption(
        Request $request,
        TokenProvider $tokenProvider,
        OptionService $optionService,
    ): Response {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Option', AccessManager::DELETE)) {
            return $response;
        }

        $tokenProvider->checkToken((string) $request->request->get('_token'));

        $productId = (int) $request->request->get('product_id');

        // Only option-products may be deleted through this screen: reject a forged id
        // pointing at any other catalog product.
        if (null === OptionProductQuery::create()->filterByProductId($productId)->findOne()) {
            return $this->pageNotFound();
        }

        $optionService->deleteOption($productId);

        return $this->generateRedirect('/admin/module/Option');
    }

    /**
     * @throws PropelException
     */
    #[Route('/calculate-raw-price', name: '_calculate_raw_price_option', methods: 'GET')]
    public function calculatePrice(Request $request): Response
    {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Option', AccessManager::VIEW)) {
            return $response;
        }

        $price = (float) $request->query->get('price');
        $tax_rule_id = (int) $request->query->get('tax_rule');
        $action = $request->query->get('action');

        $taxRule = TaxRuleQuery::create()->findPk($tax_rule_id);

        if (!$price || !$taxRule) {
            return new JsonResponse(
                [
                    'result' => (float) number_format(0, 6, '.', ''),
                ]
            );
        }

        $calculator = new Calculator();

        $calculator->loadTaxRuleWithoutProduct(
            $taxRule,
            Country::getShopLocation()
        );

        $return_price = $price;

        if ($action === 'to_tax') {
            $return_price = $calculator->getTaxedPrice($price);
        }

        if ($action === 'from_tax') {
            $return_price = $calculator->getUntaxedPrice($price);
        }

        return new JsonResponse(
            [
                'result' => (float) number_format($return_price, 6, '.', ''),
            ]
        );
    }

    /**
     * The layout of the back office prints the flash messages on every page: the merchant reads why
     * the form came back.
     */
    private function refuse(string $action, string $message, BaseForm $form, \Exception $exception): void
    {
        $this->setupFormErrorContext($action, $message, $form, $exception);

        $session = $this->getSession();

        if ($session instanceof FlashBagAwareSessionInterface) {
            $session->getFlashBag()->add('danger', $message);
        }
    }
}
