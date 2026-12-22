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

use Option\Option;
use Option\Service\File\OptionFilePolicy;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Mime\MimeTypes;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Thelia\Core\Translation\Translator;
use Thelia\Form\BaseForm;

/**
 * Which files the customers may attach to an option.
 */
class OptionFileSettingsForm extends BaseForm
{
    public static function getName(): string
    {
        return 'option_file_settings_form';
    }

    protected function buildForm(): void
    {
        $this->formBuilder
            ->add('extensions', TextType::class, ['constraints' => [new NotBlank(), new Callback($this->checkExtensions(...))]])
            ->add('max_size', IntegerType::class, ['constraints' => [new NotBlank(), new Range(min: 1, max: 100)]])
            ->add('max_unused_volume', IntegerType::class, ['constraints' => [new NotBlank(), new Range(min: 1, max: 100000), new Callback($this->checkRoomForOneFile(...))]])
            ->add('max_sender_volume', IntegerType::class, ['constraints' => [new NotBlank(), new Range(min: 1, max: 100000), new Callback($this->checkRoomForOneFile(...))]]);
    }

    /**
     * Under the size of the largest file, the limit would refuse files the shop says it takes.
     */
    private function checkRoomForOneFile(?int $value, ExecutionContextInterface $context): void
    {
        $form = $context->getObject();
        $maxSize = $form instanceof FormInterface ? $form->getParent()?->get('max_size')->getData() : null;

        if (null !== $value && null !== $maxSize && $value < $maxSize) {
            $context->addViolation(Translator::getInstance()->trans(
                'This limit cannot be under the size of the largest file, %limit% MB.',
                ['%limit%' => $maxSize],
                Option::DOMAIN_NAME,
            ));
        }
    }

    /**
     * The content of a file is compared with its extension: one whose content nothing can
     * recognise would refuse every file.
     */
    private function checkExtensions(?string $value, ExecutionContextInterface $context): void
    {
        $extensions = OptionFilePolicy::parse((string) $value);
        $unknown = array_filter($extensions, static fn (string $extension): bool => [] === MimeTypes::getDefault()->getMimeTypes($extension));

        if ([] === $extensions || [] !== $unknown) {
            $context->addViolation(Translator::getInstance()->trans(
                'Unknown file extension: %extensions%.',
                ['%extensions%' => implode(', ', $unknown) ?: '-'],
                Option::DOMAIN_NAME,
            ));
        }
    }
}
