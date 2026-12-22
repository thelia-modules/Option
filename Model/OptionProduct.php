<?php

declare(strict_types=1);

namespace Option\Model;

use Option\Enum\OptionInputType;
use Option\Enum\OptionPriceType;
use Option\Model\Base\OptionProduct as BaseOptionProduct;
use Propel\Runtime\ActiveQuery\Criteria;

/**
 * Skeleton subclass for representing a row from the 'option_product' table.
 *
 *
 *
 * You should add additional methods to this class to meet the
 * application requirements.  This class will only be generated as
 * long as it does not already exist in the output directory.
 */
class OptionProduct extends BaseOptionProduct
{
    /**
     * An option written before the input types has none: its customizable flag says it all.
     */
    public function resolveInputType(): OptionInputType
    {
        return OptionInputType::tryFrom((string) $this->getInputType())
            ?? ($this->getIsCustomizable() ? OptionInputType::Text : OptionInputType::Checkbox);
    }

    /**
     * Keeps the customizable flag in step, for whoever still reads it.
     */
    public function applyInputType(OptionInputType $inputType): self
    {
        $this->setInputType($inputType->value);
        $this->setIsCustomizable(OptionInputType::Checkbox !== $inputType);

        return $this;
    }

    public function resolvePriceType(): OptionPriceType
    {
        return OptionPriceType::tryFrom((string) $this->getPriceType()) ?? OptionPriceType::Fixed;
    }

    /**
     * @return list<OptionChoice>
     */
    public function choicesInOrder(): array
    {
        if ($this->isNew()) {
            return [];
        }

        return array_values(iterator_to_array(
            OptionChoiceQuery::create()
                ->filterByOptionId($this->getId())
                ->orderByPosition(Criteria::ASC)
                ->orderById(Criteria::ASC)
                ->find()
        ));
    }

    public function choice(int $choiceId): ?OptionChoice
    {
        return OptionChoiceQuery::create()->filterByOptionId($this->getId())->findOneById($choiceId);
    }
}
