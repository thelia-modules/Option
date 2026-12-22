<?php

declare(strict_types=1);

namespace Option\Model;

use Option\Model\Base\OptionChoice as BaseOptionChoice;
use Thelia\Model\Lang;

/**
 * Skeleton subclass for representing a row from the 'option_choice' table.
 *
 *
 *
 * You should add additional methods to this class to meet the
 * application requirements.  This class will only be generated as
 * long as it does not already exist in the output directory.
 */
class OptionChoice extends BaseOptionChoice
{
    /**
     * The title in the first of the languages that has one, the language of the shop last.
     */
    public function titleIn(string ...$locales): string
    {
        foreach ([...$locales, Lang::getDefaultLanguage()->getLocale()] as $locale) {
            $title = $this->titleWrittenIn($locale);

            if ('' !== $title) {
                return $title;
            }
        }

        return '#'.$this->getId();
    }

    /**
     * The title typed for this language, without looking for another one.
     */
    public function titleWrittenIn(string $locale): string
    {
        return trim((string) $this->setLocale($locale)->getTitle());
    }
}
