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

namespace Option\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProcessorInterface;
use Option\Enum\OptionInputType;
use Option\Option;
use Option\Service\Front\ProductOptionsService;
use Option\Service\Front\SelectedOptionsStore;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Api\Resource\CartItem;
use Thelia\Api\State\Processor\FrontCartItemProcessor;
use Thelia\Model\ProductSaleElementsQuery;

/**
 * Hands the options named in the body of POST /api/front/cart_items to the cart, which
 * judges, prices and attaches them the way it does for the product page.
 *
 * Read from the body: the core gives a listener of the cart the product and the quantity,
 * not what an addon of the resource was sent. A core without a processor of its own for the
 * cart lines (before 3.3) has nothing to decorate.
 *
 * @implements ProcessorInterface<mixed, mixed>
 */
#[AsDecorator(FrontCartItemProcessor::class, onInvalid: ContainerInterface::IGNORE_ON_INVALID_REFERENCE)]
final readonly class CartItemOptionsProcessor implements ProcessorInterface
{
    public function __construct(
        #[AutowireDecorated]
        private ProcessorInterface $inner,
        private SelectedOptionsStore $selectedOptions,
        private ProductOptionsService $productOptions,
        private TranslatorInterface $translator,
    ) {
    }

    /**
     * @param array<string, mixed> $uriVariables
     * @param array<string, mixed> $context
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        $answers = $operation instanceof Post ? $this->answersIn($context['request'] ?? null) : null;

        if (null === $answers || !$data instanceof CartItem || !isset($data->productSaleElements)) {
            return $this->inner->process($data, $operation, $uriVariables, $context);
        }

        $productId = (int) ProductSaleElementsQuery::create()->findPk($data->productSaleElements->getId())?->getProductId();
        $rows = array_column($this->productOptions->forProduct($productId), null, 'id');
        $this->refuseUnknownOptions($rows, $answers);

        foreach ($answers as $optionId => $answer) {
            if (OptionInputType::Checkbox->value === $rows[$optionId]['inputType']) {
                $answers[$optionId] = $this->ticked($answer);
            }
        }

        $this->selectedOptions->set($productId, $answers);

        try {
            return $this->inner->process($data, $operation, $uriVariables, $context);
        } finally {
            $this->selectedOptions->set($productId, []);
        }
    }

    /**
     * @return array<int, mixed>|null answer by option id, null when the body names no option
     */
    private function answersIn(mixed $request): ?array
    {
        if (!$request instanceof Request) {
            return null;
        }

        try {
            $options = $request->toArray()['CartItemOptions']['options'] ?? null;
        } catch (JsonException) {
            return null;
        }

        if (null === $options) {
            return null;
        }

        $answers = [];

        foreach (\is_array($options) ? $options : [null] as $option) {
            $optionId = \is_array($option) ? ($option['optionId'] ?? null) : null;
            $value = \is_array($option) && \array_key_exists('value', $option) ? $option['value'] : true;

            if (!\is_int($optionId) || !\is_scalar($value)) {
                throw new UnprocessableEntityHttpException('An option is written {"optionId": 1, "value": "..."}.');
            }

            $answers[$optionId] = $value;
        }

        return $answers;
    }

    /**
     * Said out loud: an option left aside in silence would be missed at the delivery.
     *
     * @param array<int, array<string, mixed>> $rows    the options of the product, by id
     * @param array<int, mixed>                $answers
     */
    private function refuseUnknownOptions(array $rows, array $answers): void
    {
        if ([] !== array_diff_key($answers, $rows)) {
            throw new UnprocessableEntityHttpException($this->translator->trans('This product does not take this option.', [], Option::DOMAIN_NAME));
        }
    }

    /**
     * @return true|null null for a box left empty
     */
    private function ticked(mixed $answer): ?true
    {
        return match ($answer) {
            true, 1, '1', 'true' => true,
            false, 0, '0', 'false' => null,
            default => throw new UnprocessableEntityHttpException($this->translator->trans('This option is a box to tick.', [], Option::DOMAIN_NAME)),
        };
    }
}
