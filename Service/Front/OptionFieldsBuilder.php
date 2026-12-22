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
use Option\Enum\OptionPriceType;
use Option\Form\Type\OptionFileType;
use Option\Form\Type\OptionGroupType;
use Option\Model\OptionFileQuery;
use Option\Model\OptionProductQuery;
use Option\Option as OptionModule;
use Option\Service\File\OptionFilePolicy;
use Option\Service\OptionPricer;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Model\Currency;
use Thelia\Model\Product;
use Thelia\Model\ProductQuery;

/**
 * Turns the options of a product into the fields of a form: one field per option, named
 * after its id, under a fieldset named 'options'.
 */
final readonly class OptionFieldsBuilder
{
    public const FIELDSET_NAME = 'options';

    public function __construct(
        private ProductOptionsService $productOptions,
        private OptionSelectionValidator $validator,
        private OptionPricer $optionPricer,
        private OptionFilePolicy $filePolicy,
        private UrlGeneratorInterface $urlGenerator,
        private RequestStack $requestStack,
        // Thelia's own Translator: the only one carrying the module catalogues.
        private TranslatorInterface $translator,
    ) {
    }

    /**
     * @param array<int, true|string> $answers the answers to start from, by option id
     *
     * @return bool false when the product takes no option: the form is left as it was
     */
    public function addTo(FormBuilderInterface $builder, int $productId, array $answers = []): bool
    {
        $rows = $this->productOptions->forProduct($productId);

        if ([] === $rows) {
            return false;
        }

        $builder->add(self::FIELDSET_NAME, OptionGroupType::class, [
            'group_label' => $this->trans('Available options'),
            // Handed to the widget so it can print a price and a description beside each
            // field without going back to the database.
            'option_rows' => $rows,
            'price_with_answers' => fn (FormInterface $fieldset): \Closure => $this->pricing($productId, $this->validAnswersOf($fieldset, $rows)),
        ]);

        $fieldset = $builder->get(self::FIELDSET_NAME);

        foreach ($rows as $row) {
            $this->addField($fieldset, $row, $answers[$row['id']] ?? null);
        }

        return true;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function addField(FormBuilderInterface $fieldset, array $row, true|string|null $answer): void
    {
        $inputType = OptionInputType::from($row['inputType']);
        $title = $row['title'] ?: $row['ref'];

        $options = [
            'required' => $row['required'],
            // The widget of the fieldset prints the title of every field but a checkbox,
            // whose own widget does.
            'label' => OptionInputType::Checkbox === $inputType ? $title : false,
            'constraints' => [
                new Callback(function (mixed $value, ExecutionContextInterface $context) use ($row): void {
                    $error = $this->validator->errorOf($row, SelectedOptionsStore::normalise($value));

                    if (null !== $error) {
                        $context->addViolation($error);
                    }
                }),
            ],
        ];

        [$type, $typeOptions] = match ($inputType) {
            OptionInputType::Checkbox => [CheckboxType::class, []],
            OptionInputType::Text => [TextType::class, []],
            OptionInputType::LongText => [TextareaType::class, []],
            OptionInputType::Date => [DateType::class, [
                'widget' => 'single_text',
                'input' => 'string',
                'invalid_message' => $this->trans('This date is not valid.'),
            ]],
            OptionInputType::Choice => [ChoiceType::class, [
                'choices' => $this->choicesOf($row),
                'choice_translation_domain' => false,
                'placeholder' => $this->trans('Choose...'),
                'invalid_message' => $this->trans('This choice is not available.'),
            ]],
            OptionInputType::File => [OptionFileType::class, [
                'upload_url' => $this->urlGenerator->generate('option_file_upload', ['optionId' => $row['id']]),
                'accepted_extensions' => $this->filePolicy->extensions(),
                'max_size' => $this->filePolicy->maxSize(),
                'file_name' => static fn (string $token): ?string => OptionFileQuery::create()
                    ->filterByOptionId($row['id'])
                    ->findOneByToken($token)
                    ?->getOriginalName(),
            ]],
        };

        // A choice deleted since, a file purged since: asked again. A text is shown whatever its
        // length, for the customer to shorten it.
        if (\is_string($answer) && $inputType->maxLength() || null !== $answer && null === $this->validator->errorOf($row, $answer)) {
            $options['data'] = $answer;
        }

        $fieldset->add((string) $row['id'], $type, $options + $typeOptions);
    }

    /**
     * @param array<string, mixed> $row
     *
     * @return array<string, string> choice id by label
     */
    private function choicesOf(array $row): array
    {
        $choices = [];

        foreach ($row['choices'] as $choice) {
            $label = $choice['title'];

            if (0.0 !== $choice['surcharge']) {
                $label .= \sprintf(' (%s)', $this->signed($choice['surcharge'], $row));
            }

            // Two choices may share a title: the second must not replace the first.
            while (isset($choices[$label])) {
                $label .= ' ';
            }

            $choices[$label] = (string) $choice['id'];
        }

        return $choices;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function signed(float $surcharge, array $row): string
    {
        $locale = $this->currentSession()?->getLang()?->getLocale() ?? \Locale::getDefault();
        $sign = $surcharge > 0 ? '+' : '';

        if (OptionPriceType::Percent->value === $row['priceType']) {
            return $sign.(new \NumberFormatter($locale, \NumberFormatter::DECIMAL))->format($surcharge).' %';
        }

        return $sign.(new \NumberFormatter($locale, \NumberFormatter::CURRENCY))->formatCurrency($surcharge, $row['currency']);
    }

    /**
     * What a price of the page becomes with the answers given so far, for the page to show what
     * the cart will charge. A surcharge in percent follows the price it is given: the one of a
     * quantity tier is not the one of a single unit.
     *
     * @param array<int, true|string> $answers answer by option id
     *
     * @return \Closure(float, bool, ?float=): float a unit price of the product, taxes included or not; the
     *                                               third argument is the price charged when the first is struck
     */
    private function pricing(int $productId, array $answers): \Closure
    {
        $product = [] === $answers ? null : ProductQuery::create()->findPk($productId);

        if (!$product instanceof Product) {
            return static fn (float $price, bool $taxed, ?float $chargedPrice = null): float => $price;
        }

        $options = OptionProductQuery::create()->findPks(array_keys($answers));
        $currency = $this->currentSession()?->getCurrency() ?? Currency::getDefaultCurrency();

        return function (float $price, bool $taxed, ?float $chargedPrice = null) use ($product, $options, $answers, $currency): float {
            $chargedPrice ??= $price;
            $hostPrice = $taxed ? $this->optionPricer->untaxedOn($product, $chargedPrice) : $chargedPrice;
            $supplement = 0.0;

            foreach ($options as $option) {
                $supplement += $this->optionPricer->taxedSurcharge($option, $answers[(int) $option->getId()], $currency, $hostPrice);
            }

            return $price + ($taxed ? $supplement : $this->optionPricer->untaxedOn($product, $supplement));
        };
    }

    /**
     * An answer the cart would refuse adds nothing to the price.
     *
     * @param list<array<string, mixed>> $rows
     *
     * @return array<int, true|string> answer by option id
     */
    private function validAnswersOf(FormInterface $fieldset, array $rows): array
    {
        $answers = [];

        foreach ($rows as $row) {
            $value = SelectedOptionsStore::normalise($fieldset->get((string) $row['id'])->getData());

            if (null !== $value && null === $this->validator->errorOf($row, $value)) {
                $answers[$row['id']] = $value;
            }
        }

        return $answers;
    }

    private function currentSession(): ?Session
    {
        $request = $this->requestStack->getCurrentRequest();
        $session = $request?->hasSession() ? $request->getSession() : null;

        return $session instanceof Session ? $session : null;
    }

    private function trans(string $message): string
    {
        return $this->translator->trans($message, [], OptionModule::DOMAIN_NAME);
    }
}
