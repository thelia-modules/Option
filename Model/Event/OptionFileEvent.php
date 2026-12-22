<?php

namespace Option\Model\Event;

use Propel\Runtime\ActiveRecord\ActiveRecordInterface;
use Propel\Runtime\Event\ActiveRecordEvent;
use Option\Model\OptionFile;

class OptionFileEvent extends ActiveRecordEvent
{
    const PRE_SAVE = 'propel.pre.save.option_file';
    const POST_SAVE = 'propel.post.save.option_file';
    const PRE_INSERT = 'propel.pre.insert.option_file';
    const POST_INSERT = 'propel.post.insert.option_file';
    const PRE_UPDATE = 'propel.pre.update.option_file';
    const POST_UPDATE = 'propel.post.update.option_file';
    const PRE_DELETE = 'propel.pre.delete.option_file';
    const POST_DELETE = 'propel.post.delete.option_file';

    /** @var OptionFile */
    protected $model;

    /**
     * @param OptionFile|ActiveRecordInterface $optionFile
     */
    public function __construct(OptionFile $optionFile)
    {
        $this->model = $optionFile;
    }

    /**
     * @return OptionFile|ActiveRecordInterface
     */
    public function getModel()
    {
        return $this->model;
    }
}
