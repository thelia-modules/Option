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

namespace Option\Form;

use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Thelia\Form\BaseForm;

/**
 * The options of a line of the cart. The fields of the options are added by
 * Option\EventListeners\CartItemOptionsFormListener, from the line the form is built with.
 */
class CartItemOptionsForm extends BaseForm
{
    public static function getName(): string
    {
        return 'option_cart_item_options';
    }

    protected function buildForm(): void
    {
        $this->formBuilder->add('cart_item_id', HiddenType::class, ['constraints' => [new NotBlank()]]);
    }
}
