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
        $value = $data['choice'] ?? $data['file'] ?? $data['value'] ?? null;

        return \is_string($value) || \is_int($value) ? (string) $value : true;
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
