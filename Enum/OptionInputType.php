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

namespace Option\Enum;

/**
 * How the customer answers an option.
 */
enum OptionInputType: string
{
    case Checkbox = 'checkbox';
    case Text = 'text';
    case LongText = 'long_text';
    case Choice = 'choice';
    case Date = 'date';
    case File = 'file';

    /** The most characters a typed answer holds, null for an answer that is not typed. */
    public function maxLength(): ?int
    {
        return match ($this) {
            self::Text => 50,
            self::LongText => 2000,
            default => null,
        };
    }

    /**
     * The label of the type in the back office, a translation key of the module.
     */
    public function label(): string
    {
        return match ($this) {
            self::Checkbox => 'Checkbox',
            self::Text => 'Short text',
            self::LongText => 'Long text',
            self::Choice => 'List of choices',
            self::Date => 'Date',
            self::File => 'File',
        };
    }
}
