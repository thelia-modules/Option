<?php

declare(strict_types=1);

namespace Option\Event;

use Option\Enum\OptionInputType;
use Thelia\Core\Event\Product\ProductCreateEvent;

class OptionProductCreateEvent extends ProductCreateEvent
{
    /** @var bool */
    protected bool $isOption;

    protected bool $isCustomizable = false;

    protected ?OptionInputType $inputType = null;

    protected bool $isRequired = false;

    /**
     * @return bool|null
     */
    public function isOption(): ?bool
    {
        return $this->isOption;
    }

    /**
     * @param bool $isOption
     */
    public function setIsOption(bool $isOption): OptionProductCreateEvent
    {
        $this->isOption = $isOption;
        return $this;
    }

    public function isCustomizable(): bool
    {
        return $this->isCustomizable;
    }

    public function setIsCustomizable(bool $isCustomizable): OptionProductCreateEvent
    {
        $this->isCustomizable = $isCustomizable;
        return $this;
    }

    /**
     * Null leaves the customizable flag say what the option asks for.
     */
    public function getInputType(): ?OptionInputType
    {
        return $this->inputType;
    }

    public function setInputType(?OptionInputType $inputType): OptionProductCreateEvent
    {
        $this->inputType = $inputType;

        return $this;
    }

    public function isRequired(): bool
    {
        return $this->isRequired;
    }

    public function setIsRequired(bool $isRequired): OptionProductCreateEvent
    {
        $this->isRequired = $isRequired;

        return $this;
    }
}
