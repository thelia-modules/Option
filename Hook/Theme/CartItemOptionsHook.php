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

namespace Option\Hook\Theme;

use Option\Controller\Front\CartItemOptionsController;
use Option\Form\CartItemOptionsForm;
use Option\Option;
use Option\Service\Front\AttachedOptionsService;
use Option\Service\Front\CartItemOptionsEditor;
use Option\Service\Front\CartOptionRows;
use Option\Service\Front\OptionFieldsBuilder;
use Option\Service\Front\OptionSelectionValidator;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\RequestStack;
use Thelia\Core\Form\TheliaFormFactory;
use Thelia\Core\Hook\Theme\ThemeHookInterface;
use Thelia\Core\Translation\Translator;
use Thelia\Model\CartItemQuery;
use Twig\Environment;

/**
 * The paid options of a cart line, listed under it in the checkout tunnel.
 *
 * The theme declares the point with theme_hook('cart.item.bottom', {cartItem: cartItem}),
 * where `cartItem` is the DTO the card already holds. Nothing is computed theme-side:
 * the id is all the module needs to find what is attached to the line.
 */
final readonly class CartItemOptionsHook implements ThemeHookInterface
{
    private const HOOK_NAME = 'cart.item.bottom';

    public function __construct(
        private Environment $twig,
        private AttachedOptionsService $attachedOptions,
        private CartItemOptionsEditor $editor,
        private TheliaFormFactory $formFactory,
        private RequestStack $requestStack,
        private CartOptionRows $cartOptionRows,
        private OptionSelectionValidator $validator,
    ) {
    }

    public function supports(string $hookName): bool
    {
        return self::HOOK_NAME === $hookName;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function render(string $hookName, array $parameters): string
    {
        $cartItemId = $this->cartItemId($parameters);
        $options = $this->attachedOptions->forCartItem($cartItemId);
        $withdrawn = $this->cartOptionRows->withdrawnFrom($cartItemId);
        $editForm = $this->editForm($cartItemId, [] !== $withdrawn);

        // A line that takes no option gets nothing at all, not an empty block: the card is
        // already dense, and an empty container would still take its margin.
        if ([] === $options && null === $editForm) {
            return '';
        }

        return $this->twig->render('@OptionModule/theme_hook/cart_item_options.html.twig', [
            'options' => $options,
            'cart_item_id' => $cartItemId,
            'edit_form' => $editForm,
            'withdrawn_errors' => null === $editForm ? [] : $this->validator->withdrawnErrors($withdrawn),
            'edit_error' => $this->takeError($cartItemId),
            'i18ns' => [
                'edit_options' => Translator::getInstance()->trans('Change the options', [], Option::DOMAIN_NAME),
                'save_options' => Translator::getInstance()->trans('Save the options', [], Option::DOMAIN_NAME),
                'included_options' => Translator::getInstance()->trans('Included options:', [], Option::DOMAIN_NAME),
            ],
        ]);
    }

    /**
     * The form that changes the options of the line, or null when there is nothing to change. It has
     * no field when all it can do is to take off an option the product no longer takes.
     */
    private function editForm(int $cartItemId, bool $holdsAWithdrawnOption): ?FormView
    {
        $cartItem = $cartItemId > 0 ? CartItemQuery::create()->findPk($cartItemId) : null;

        if (null === $cartItem || !$this->editor->isEditable($cartItem)) {
            return null;
        }

        $view = $this->formFactory
            ->createForm(CartItemOptionsForm::getName(), FormType::class, ['cart_item_id' => $cartItemId])
            ->createView()
            ->getView();

        if (!isset($view->children[OptionFieldsBuilder::FIELDSET_NAME])) {
            return $holdsAWithdrawnOption ? $view : null;
        }

        // The cart prints one such form per line: the ids must differ, the names need not.
        foreach ($view->children[OptionFieldsBuilder::FIELDSET_NAME]->children as $field) {
            $field->vars['id'] .= '_line_'.$cartItemId;
        }

        return $view;
    }

    /**
     * Why the last change of this line was refused, told once.
     */
    private function takeError(int $cartItemId): ?string
    {
        $request = $this->requestStack->getCurrentRequest();
        $session = true === $request?->hasSession() ? $request->getSession() : null;
        $error = $session?->get(CartItemOptionsController::ERROR_SESSION_KEY)[$cartItemId] ?? null;

        if (null !== $error) {
            $session->remove(CartItemOptionsController::ERROR_SESSION_KEY);
        }

        return $error;
    }

    /**
     * The theme passes its own cart item DTO. A theme handing over the Propel model, an
     * array, or the id alone is read too.
     *
     * @param array<string, mixed> $parameters
     */
    private function cartItemId(array $parameters): int
    {
        $cartItem = $parameters['cartItem'] ?? null;

        if (\is_array($cartItem)) {
            return (int) ($cartItem['id'] ?? 0);
        }

        if (\is_object($cartItem)) {
            if (method_exists($cartItem, 'getId')) {
                return (int) $cartItem->getId();
            }

            if (property_exists($cartItem, 'id')) {
                return (int) $cartItem->id;
            }
        }

        return (int) ($parameters['cart_item_id'] ?? 0);
    }
}
