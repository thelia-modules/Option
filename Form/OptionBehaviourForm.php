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

use Option\Enum\OptionInputType;
use Option\Enum\OptionPriceType;
use Option\Form\Type\OptionChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;
use Thelia\Form\BaseForm;

/**
 * What an option asks the customer, and how it is priced.
 */
class OptionBehaviourForm extends BaseForm
{
    public static function getName(): string
    {
        return 'option_behaviour_form';
    }

    protected function buildForm(): void
    {
        $this->formBuilder
            ->add('id', IntegerType::class, ['constraints' => [new NotBlank()]])
            ->add('locale', TextType::class, ['constraints' => [new NotBlank()]])
            ->add('input_type', EnumType::class, ['class' => OptionInputType::class, 'constraints' => [new NotBlank()]])
            ->add('is_required', CheckboxType::class, ['required' => false])
            ->add('price_type', EnumType::class, ['class' => OptionPriceType::class, 'constraints' => [new NotBlank()]])
            ->add('percentage', NumberType::class, ['required' => false, 'constraints' => [new Range(min: 0, max: 1000)]])
            ->add('choices', CollectionType::class, [
                'entry_type' => OptionChoiceType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'required' => false,
            ]);
    }
}
