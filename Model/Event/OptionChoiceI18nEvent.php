<?php

namespace Option\Model\Event;

use Propel\Runtime\ActiveRecord\ActiveRecordInterface;
use Propel\Runtime\Event\ActiveRecordEvent;
use Option\Model\OptionChoiceI18n;

class OptionChoiceI18nEvent extends ActiveRecordEvent
{
    const PRE_SAVE = 'propel.pre.save.option_choice_i18n';
    const POST_SAVE = 'propel.post.save.option_choice_i18n';
    const PRE_INSERT = 'propel.pre.insert.option_choice_i18n';
    const POST_INSERT = 'propel.post.insert.option_choice_i18n';
    const PRE_UPDATE = 'propel.pre.update.option_choice_i18n';
    const POST_UPDATE = 'propel.post.update.option_choice_i18n';
    const PRE_DELETE = 'propel.pre.delete.option_choice_i18n';
    const POST_DELETE = 'propel.post.delete.option_choice_i18n';

    /** @var OptionChoiceI18n */
    protected $model;

    /**
     * @param OptionChoiceI18n|ActiveRecordInterface $optionChoiceI18n
     */
    public function __construct(OptionChoiceI18n $optionChoiceI18n)
    {
        $this->model = $optionChoiceI18n;
    }

    /**
     * @return OptionChoiceI18n|ActiveRecordInterface
     */
    public function getModel()
    {
        return $this->model;
    }
}
