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

namespace Option\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * A file the customer attaches to an option.
 *
 * The form carries the token of a file already sent, never the file: the add-to-cart form
 * is submitted as JSON by the theme, and the front API takes the same token.
 */
final class OptionFileType extends AbstractType
{
    public function getParent(): string
    {
        return TextType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'option_file';
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefaults([
                'upload_url' => '',
                'accepted_extensions' => [],
                'max_size' => 0,
                // fn(?string $token): ?string, the name of the file already sent
                'file_name' => null,
            ])
            ->setAllowedTypes('upload_url', 'string')
            ->setAllowedTypes('accepted_extensions', 'array')
            ->setAllowedTypes('max_size', 'int')
            ->setAllowedTypes('file_name', ['null', \Closure::class]);
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $token = $form->getViewData();

        $view->vars['upload_url'] = $options['upload_url'];
        $view->vars['accepted_extensions'] = $options['accepted_extensions'];
        $view->vars['max_size'] = $options['max_size'];
        $view->vars['file_name'] = \is_string($token) && '' !== $token && null !== $options['file_name']
            ? ($options['file_name'])($token)
            : null;
    }
}
