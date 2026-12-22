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

namespace Option\Controller\Front;

use Option\Form\CartItemOptionsForm;
use Option\Option;
use Option\Service\Front\CartItemOptionsEditor;
use Option\Service\Front\CartOptionRows;
use Option\Service\Front\OptionFieldsBuilder;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Controller\Front\BaseFrontController;
use Thelia\Core\Form\TheliaFormFactory;
use Thelia\Domain\Cart\CartFacade;
use Thelia\Domain\Cart\Exception\InvalidCartException;
use Thelia\Domain\Cart\Exception\NotEnoughStockException;
use Thelia\Model\CartItemQuery;
use Thelia\Tools\RedirectUrl;
use Thelia\Tools\URL;

final class CartItemOptionsController extends BaseFrontController
{
    public const ERROR_SESSION_KEY = 'option.cart_item_error';

    #[Route('/option/cart-item/{cartItemId}', name: 'option_cart_item_update', requirements: ['cartItemId' => '\d+'], methods: ['POST'])]
    public function update(
        int $cartItemId,
        Request $request,
        CartFacade $cartFacade,
        CartItemOptionsEditor $editor,
        TheliaFormFactory $formFactory,
        TranslatorInterface $translator,
        CartOptionRows $cartOptionRows,
    ): Response {
        $cart = $cartFacade->getCartFromSession();

        // Looked for in the cart of the session: the line of somebody else is not found.
        $cartItem = null === $cart ? null : CartItemQuery::create()->filterByCartId($cart->getId())->findOneById($cartItemId);

        if (null === $cartItem || !$editor->isEditable($cartItem)) {
            throw new NotFoundHttpException('Cart line not found.');
        }

        $form = $formFactory->createForm(CartItemOptionsForm::getName(), FormType::class, ['cart_item_id' => $cartItemId])->getForm();
        $form->handleRequest($request);

        $error = $translator->trans('Your options could not be saved, please try again.', [], Option::DOMAIN_NAME);

        $fieldset = $form->has(OptionFieldsBuilder::FIELDSET_NAME) ? $form->get(OptionFieldsBuilder::FIELDSET_NAME) : null;

        // No field when the product takes no option any more: the ones of the line are taken off.
        if ($form->isSubmitted() && (null !== $fieldset || [] !== $cartOptionRows->withdrawnFrom($cartItemId))) {
            if ($form->isValid()) {
                try {
                    $editor->replace($cartItem, $fieldset?->getData() ?? []);
                    $error = null;
                } catch (InvalidCartException|NotEnoughStockException $exception) {
                    $error = $exception->getMessage() ?: $error;
                }
            } elseif (null !== $fieldset && \count($fieldset->getErrors(true)) > 0) {
                $titles = array_column($fieldset->getConfig()->getOption('option_rows'), 'title', 'id');
                $error = implode(' ', array_map(
                    static fn (FormError $fieldError): string => \sprintf('%s: %s', $titles[$fieldError->getOrigin()?->getName()] ?? '', $fieldError->getMessage()),
                    iterator_to_array($fieldset->getErrors(true)),
                ));
            }
        }

        if (null !== $error) {
            $request->getSession()->set(self::ERROR_SESSION_KEY, [$cartItemId => $error]);
        }

        $back = (string) $request->headers->get('referer');

        return new RedirectResponse(
            RedirectUrl::isSafe($back, $request->getHost()) ? $back : URL::getInstance()->getIndexPage(),
            Response::HTTP_SEE_OTHER,
        );
    }
}
