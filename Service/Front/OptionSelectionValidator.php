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
use Option\Model\OptionFileQuery;
use Option\Option as OptionModule;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Judges the answers given to the options of a product.
 *
 * The fields of the page and the cart both ask here, so an answer sent without the page is
 * refused for the same reason, in the same words, as one typed in it.
 */
final readonly class OptionSelectionValidator
{
    public function __construct(
        private ProductOptionsService $productOptions,
        // Thelia's own Translator: the only one carrying the module catalogues.
        private TranslatorInterface $translator,
    ) {
    }

    /**
     * @param array<int, true|string> $selection answer by option id
     * @param list<int>               $outdated  options whose question changed since they were answered
     *
     * @return array<int, string> translated message by option id
     */
    public function errorsFor(int $productId, array $selection, array $outdated = []): array
    {
        $errors = [];

        foreach ($this->productOptions->forProduct($productId) as $row) {
            $error = \in_array($row['id'], $outdated, true)
                ? $this->trans('This option has changed, please answer it again.')
                : $this->errorOf($row, $selection[$row['id']] ?? null);

            if (null !== $error) {
                $errors[$row['id']] = \sprintf('%s: %s', $row['title'] ?: $row['ref'], $error);
            }
        }

        return $errors;
    }

    /**
     * @param list<?string> $titles titles of the options the product no longer takes
     *
     * @return list<string> translated message
     */
    public function withdrawnErrors(array $titles): array
    {
        return array_map(
            fn (?string $title): string => null === $title
                ? $this->trans('One of its options is no longer offered.')
                : \sprintf('%s: %s', $title, $this->trans('This option is no longer offered.')),
            $titles,
        );
    }

    /**
     * @param array<string, mixed> $row a row of ProductOptionsService::forProduct()
     */
    public function errorOf(array $row, true|string|null $value): ?string
    {
        $inputType = OptionInputType::from($row['inputType']);

        if (null === $value) {
            return $row['required'] ? $this->trans('This option is mandatory.') : null;
        }

        return match ($inputType) {
            OptionInputType::Checkbox => true === $value ? null : $this->trans('This option is a box to tick.'),
            OptionInputType::Text, OptionInputType::LongText => $this->textError($value, (int) $inputType->maxLength()),
            OptionInputType::Choice => \is_string($value) && ctype_digit($value) && \in_array((int) $value, array_column($row['choices'], 'id'), true)
                ? null
                : $this->trans('This choice is not available.'),
            OptionInputType::Date => self::isDate($value) ? null : $this->trans('This date is not valid.'),
            OptionInputType::File => $this->isUploaded($value, $row['id'])
                ? null
                : $this->trans('This file is no longer available, please send it again.'),
        };
    }

    private function textError(true|string $value, int $maxLength): ?string
    {
        if (true === $value) {
            return $this->trans('This option needs a text.');
        }

        return mb_strlen($value) > $maxLength
            ? $this->trans('This text is too long, %limit% characters at most.', ['%limit%' => $maxLength])
            : null;
    }

    private static function isDate(true|string $value): bool
    {
        return \is_string($value)
            && 1 === preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts)
            && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }

    private function isUploaded(true|string $value, int $optionId): bool
    {
        return \is_string($value)
            && OptionFileQuery::create()->filterByToken($value)->filterByOptionId($optionId)->exists();
    }

    /**
     * @param array<string, mixed> $parameters
     */
    private function trans(string $message, array $parameters = []): string
    {
        return $this->translator->trans($message, $parameters, OptionModule::DOMAIN_NAME);
    }
}
