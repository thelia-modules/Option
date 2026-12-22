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
namespace Option\Tests\Integration;

use Option\Form\OptionFileSettingsForm;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Thelia\Core\Form\TheliaFormFactory;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * A limit under the size of one file would refuse files the shop says it takes.
 */
final class OptionFileSettingsFormTest extends ActionIntegrationTestCase
{
    #[DataProvider('settings')]
    public function testTheLimitsLeaveRoomForTheLargestFile(int $size, int $unused, int $sender, bool $valid): void
    {
        $form = $this->getService(TheliaFormFactory::class)
            ->createForm(OptionFileSettingsForm::getName(), FormType::class, options: ['csrf_protection' => false])
            ->getForm();

        $form->submit(['extensions' => 'pdf', 'max_size' => $size, 'max_unused_volume' => $unused, 'max_sender_volume' => $sender]);

        self::assertSame($valid, $form->isValid(), (string) $form->getErrors(true));
    }

    /**
     * @return iterable<string, array{int, int, int, bool}>
     */
    public static function settings(): iterable
    {
        yield 'the defaults' => [5, 500, 50, true];
        yield 'room for one file' => [5, 5, 5, true];
        yield 'less than one file in the shop' => [20, 10, 50, false];
        yield 'less than one file for an address' => [60, 500, 50, false];
    }
}
