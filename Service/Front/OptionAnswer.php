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
use Option\Model\OptionCartItemOrderProduct;
use Option\Model\OptionFileQuery;
use Option\Model\OptionProduct;

/**
 * The answer to an option, between the form that collects it and the row that keeps it.
 *
 * `value` is always what a person reads (the title of the choice, the name of the file), so
 * an order still reads right once the choice or the option is gone. What the answer was
 * beyond that text sits beside it: `choice` for the id, `file` for the token.
 */
final class OptionAnswer
{
    /** The title of the option, beside its answer: what names it once it is gone. */
    public const OPTION_TITLE = 'option_title';

    /**
     * @return array<string, mixed> what option_cart_item_order_product.customization_data keeps
     */
    public static function toRow(OptionProduct $option, true|string $value, string $locale): array
    {
        if (true === $value) {
            return [];
        }

        return match ($option->resolveInputType()) {
            OptionInputType::Checkbox => [],
            OptionInputType::Text, OptionInputType::LongText => ['value' => $value],
            OptionInputType::Date => ['value' => $value, 'type' => OptionInputType::Date->value],
            OptionInputType::Choice => [
                'value' => (string) $option->choice((int) $value)?->titleIn($locale),
                'type' => OptionInputType::Choice->value,
                'choice' => (int) $value,
            ],
            OptionInputType::File => [
                'value' => (string) OptionFileQuery::create()->findOneByToken($value)?->getOriginalName(),
                'type' => OptionInputType::File->value,
                'file' => $value,
            ],
        };
    }

    /**
     * The answer as the form gave it: true for a ticked box, a text otherwise.
     */
    public static function fromRow(OptionCartItemOrderProduct $row): true|string
    {
        $data = self::data($row);

        if (OptionInputType::Checkbox->value === ($data['type'] ?? null)) {
            return true;
        }

        $value = $data['choice'] ?? $data['file'] ?? $data['value'] ?? null;

        return \is_string($value) || \is_int($value) ? (string) $value : true;
    }

    /**
     * The answer when it still answers what the option asks: null once the merchant turned a
     * text into a date, a list into a box. Short and long texts are one kind.
     */
    public static function currentFromRow(OptionCartItemOrderProduct $row, OptionProduct $option): true|string|null
    {
        $data = self::data($row);
        // A text and a ticked box are kept without a type: one has a value, the other has not.
        $given = OptionInputType::tryFrom((string) ($data['type'] ?? ''))
            ?? (isset($data['value']) ? OptionInputType::Text : OptionInputType::Checkbox);

        return self::kindOf($given) === self::kindOf($option->resolveInputType()) ? self::fromRow($row) : null;
    }

    /**
     * The title the option had when it was picked. Null on a line written before 3.1.
     */
    public static function optionTitle(OptionCartItemOrderProduct $row): ?string
    {
        $title = self::data($row)[self::OPTION_TITLE] ?? null;

        return \is_string($title) && '' !== $title ? $title : null;
    }

    private static function kindOf(OptionInputType $inputType): OptionInputType
    {
        return OptionInputType::LongText === $inputType ? OptionInputType::Text : $inputType;
    }

    /**
     * @return array<string, mixed>
     */
    public static function data(OptionCartItemOrderProduct $row): array
    {
        // Whatever a past version of the module wrote is not worth an error on the cart page.
        $data = json_decode((string) $row->getCustomizationData(), true);

        return \is_array($data) ? $data : [];
    }
}
