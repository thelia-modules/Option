<?php

namespace Option\Model\Event;

use Propel\Runtime\ActiveRecord\ActiveRecordInterface;
use Propel\Runtime\Event\ActiveRecordEvent;
use Option\Model\OptionChoice;

class OptionChoiceEvent extends ActiveRecordEvent
{
    const PRE_SAVE = 'propel.pre.save.option_choice';
    const POST_SAVE = 'propel.post.save.option_choice';
    const PRE_INSERT = 'propel.pre.insert.option_choice';
    const POST_INSERT = 'propel.post.insert.option_choice';
    const PRE_UPDATE = 'propel.pre.update.option_choice';
    const POST_UPDATE = 'propel.post.update.option_choice';
    const PRE_DELETE = 'propel.pre.delete.option_choice';
    const POST_DELETE = 'propel.post.delete.option_choice';

    /** @var OptionChoice */
    protected $model;

    /**
     * @param OptionChoice|ActiveRecordInterface $optionChoice
     */
    public function __construct(OptionChoice $optionChoice)
    {
        $this->model = $optionChoice;
    }

    /**
     * @return OptionChoice|ActiveRecordInterface
     */
    public function getModel()
    {
        return $this->model;
    }
}
