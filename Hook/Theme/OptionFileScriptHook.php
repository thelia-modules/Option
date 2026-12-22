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

namespace Option\Hook\Theme;

use Option\Enum\OptionInputType;
use Option\Model\OptionProductQuery;
use Thelia\Core\Hook\Theme\ThemeHookInterface;
use Twig\Environment;

/**
 * The script that sends a file as soon as it is chosen. At the bottom of every page, since a
 * product is also shown in a panel loaded later; not at all in a shop that asks for no file.
 */
final readonly class OptionFileScriptHook implements ThemeHookInterface
{
    public function __construct(
        private Environment $twig,
    ) {
    }

    public function supports(string $hookName): bool
    {
        return 'layout.body.bottom' === $hookName;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function render(string $hookName, array $parameters): string
    {
        return OptionProductQuery::create()->filterByInputType(OptionInputType::File->value)->exists()
            ? $this->twig->render('@OptionModule/theme_hook/option_file_script.html.twig')
            : '';
    }
}
