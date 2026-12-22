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

namespace Option\Service\Back;

use Option\Enum\OptionInputType;
use Option\Model\Map\OptionProductTableMap;
use Option\Model\OptionChoice;
use Option\Model\OptionProduct;
use Propel\Runtime\Propel;
use Thelia\Model\Lang;

/**
 * Writes what an option asks the customer, and its list of choices.
 */
final readonly class OptionBehaviourUpdater
{
    /**
     * @param array<string, mixed> $data the data of OptionBehaviourForm
     */
    public function update(OptionProduct $option, array $data): void
    {
        $connection = Propel::getWriteConnection(OptionProductTableMap::DATABASE_NAME);
        $connection->beginTransaction();

        try {
            $option
                ->applyInputType($data['input_type'])
                ->setIsRequired((bool) $data['is_required'])
                ->setPriceType($data['price_type']->value)
                ->setPercentage(number_format((float) $data['percentage'], 6, '.', ''))
                ->save();

            // The choices of an option that is no longer a list are kept: the merchant who
            // changes their mind finds them again.
            if (OptionInputType::Choice === $data['input_type']) {
                $this->writeChoices($option, $data['choices'] ?? [], (string) $data['locale']);
            }

            $connection->commit();
        } catch (\Throwable $throwable) {
            $connection->rollBack();

            throw $throwable;
        }
    }

    /**
     * @param array<int, array{id: ?int, title: ?string, surcharge: ?float}> $rows
     */
    private function writeChoices(OptionProduct $option, array $rows, string $locale): void
    {
        $existing = [];

        foreach ($option->choicesInOrder() as $choice) {
            $existing[(int) $choice->getId()] = $choice;
        }

        $position = 0;

        foreach ($rows as $row) {
            $title = trim((string) ($row['title'] ?? ''));
            // Looked for among the choices of this option only: an id from elsewhere is a new choice.
            $choice = $existing[(int) ($row['id'] ?? 0)] ?? null;

            if (null === $choice && '' === $title) {
                continue;
            }

            if (null !== $choice) {
                unset($existing[(int) $choice->getId()]);
            }

            $choice ??= (new OptionChoice())->setOptionId($option->getId());
            $choice
                ->setPosition(++$position)
                ->setSurcharge(number_format((float) ($row['surcharge'] ?? 0), 6, '.', ''));
            $this->writeTitle($choice, $title, $locale);
            $choice->save();
        }

        foreach ($existing as $choice) {
            $choice->delete();
        }
    }

    /**
     * An empty title is not a translation: the choice keeps the title of the shop language there.
     * In the shop language itself nothing stands behind it, so the title it had stays.
     */
    private function writeTitle(OptionChoice $choice, string $title, string $locale): void
    {
        if ($title === $choice->titleWrittenIn($locale)) {
            return;
        }

        if ('' !== $title) {
            $choice->setTitle($title);
        } elseif ($locale !== Lang::getDefaultLanguage()->getLocale()) {
            $choice->setTitle(null);
        }
    }
}
