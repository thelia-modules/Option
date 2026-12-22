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

namespace Option\Service\File;

use Option\Option as OptionModule;

/**
 * Which files a customer may attach to an option.
 */
final readonly class OptionFilePolicy
{
    public const CONFIG_EXTENSIONS = 'file_extensions';
    public const CONFIG_MAX_SIZE = 'file_max_size_mb';

    public const CONFIG_MAX_UNUSED_VOLUME = 'file_max_unused_volume_mb';
    public const CONFIG_MAX_SENDER_VOLUME = 'file_max_sender_volume_mb';

    public const DEFAULT_EXTENSIONS = 'pdf,jpg,jpeg,png';
    public const DEFAULT_MAX_SIZE_MB = 5;
    public const DEFAULT_MAX_UNUSED_VOLUME_MB = 500;
    public const DEFAULT_MAX_SENDER_VOLUME_MB = 50;

    /**
     * @return list<string> lower case, without a dot
     */
    public function extensions(): array
    {
        return self::parse((string) OptionModule::getConfigValue(self::CONFIG_EXTENSIONS, self::DEFAULT_EXTENSIONS));
    }

    /** In bytes. */
    public function maxSize(): int
    {
        return self::bytes(self::CONFIG_MAX_SIZE, self::DEFAULT_MAX_SIZE_MB);
    }

    /** What the files no order holds may take together, in bytes. */
    public function maxUnusedVolume(): int
    {
        return self::bytes(self::CONFIG_MAX_UNUSED_VOLUME, self::DEFAULT_MAX_UNUSED_VOLUME_MB);
    }

    /** What the files one address sent in a day may take together, in bytes. */
    public function maxSenderVolume(): int
    {
        return self::bytes(self::CONFIG_MAX_SENDER_VOLUME, self::DEFAULT_MAX_SENDER_VOLUME_MB);
    }

    private static function bytes(string $setting, int $default): int
    {
        return max(1, (int) OptionModule::getConfigValue($setting, (string) $default)) * 1024 * 1024;
    }

    /**
     * @return list<string>
     */
    public static function parse(string $extensions): array
    {
        $parsed = array_map(
            static fn (string $extension): string => strtolower(ltrim(trim($extension), '.')),
            explode(',', $extensions),
        );

        return array_values(array_unique(array_filter($parsed, static fn (string $extension): bool => 1 === preg_match('/^[a-z0-9]+$/', $extension))));
    }
}
