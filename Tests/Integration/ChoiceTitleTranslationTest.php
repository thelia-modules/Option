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

use Option\Enum\OptionInputType;
use Option\Enum\OptionPriceType;
use Option\Model\OptionChoice;
use Option\Model\OptionChoiceQuery;
use Option\Model\OptionProduct;
use Option\Service\Back\OptionBehaviourUpdater;
use Option\Tests\Support\OptionFixtures;
use Thelia\Model\Lang;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * Saving a list in a language writes the titles typed in it, and nothing else.
 */
final class ChoiceTitleTranslationTest extends ActionIntegrationTestCase
{
    use OptionFixtures;

    private OptionProduct $option;

    private int $choiceId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->option = $this->optionOf($this->product(10), OptionInputType::Choice, choices: ['Silk' => 3]);
        $this->choiceId = (int) $this->option->choicesInOrder()[0]->getId();
    }

    public function testATitleLeftEmptyIsNotATranslation(): void
    {
        $this->save('fr_FR', '', 4);

        self::assertSame('', $this->choice()->titleWrittenIn('fr_FR'));
        self::assertSame('Silk', $this->choice()->titleIn('fr_FR', 'en_US'));
        self::assertEqualsWithDelta(4.0, (float) $this->choice()->getSurcharge(), 0.00001, 'the rest is saved');
    }

    public function testATitleTypedIsOne(): void
    {
        $this->save('fr_FR', 'Soie', 3);
        self::assertSame('Soie', $this->choice()->titleWrittenIn('fr_FR'));

        $this->save('fr_FR', '', 3);
        self::assertSame('', $this->choice()->titleWrittenIn('fr_FR'), 'taken back');
        self::assertSame('Silk', $this->choice()->titleWrittenIn('en_US'));
    }

    public function testTheTitleOfTheShopLanguageIsNotEmptied(): void
    {
        $locale = Lang::getDefaultLanguage()->getLocale();
        $this->save($locale, 'Satin', 3);
        $this->save($locale, '', 3);

        self::assertSame('Satin', $this->choice()->titleWrittenIn($locale));
    }

    public function testARemovedChoiceIsStillDeleted(): void
    {
        $this->getService(OptionBehaviourUpdater::class)->update($this->option, ['choices' => []] + $this->behaviour('en_US'));

        self::assertNull(OptionChoiceQuery::create()->findPk($this->choiceId));
    }

    private function save(string $locale, string $title, float $surcharge): void
    {
        $this->getService(OptionBehaviourUpdater::class)->update($this->option, [
            'choices' => [['id' => $this->choiceId, 'title' => $title, 'surcharge' => $surcharge]],
        ] + $this->behaviour($locale));
    }

    /**
     * @return array<string, mixed>
     */
    private function behaviour(string $locale): array
    {
        return [
            'locale' => $locale,
            'input_type' => OptionInputType::Choice,
            'is_required' => false,
            'price_type' => OptionPriceType::Fixed,
            'percentage' => 0,
        ];
    }

    private function choice(): OptionChoice
    {
        $choice = OptionChoiceQuery::create()->findPk($this->choiceId);
        $choice->reload(true);

        return $choice;
    }
}
