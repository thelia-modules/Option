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
use Option\EventListeners\OrderOptionGuardListener;
use Option\Exception\OptionAnswersRefusedException;
use Option\Form\CartItemOptionsForm;
use Option\Model\OptionFile;
use Option\Model\OptionProduct;
use Option\Service\Front\CartItemOptionsEditor;
use Option\Tests\Support\OptionFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Thelia\Core\Event\Order\OrderEvent;
use Thelia\Core\Form\TheliaFormFactory;
use Thelia\Model\CartItem;
use Thelia\Model\Order;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * The merchant changes what an option asks while carts already hold an answer to it.
 */
final class ChangedOptionTypeTest extends ActionIntegrationTestCase
{
    use OptionFixtures;

    #[DataProvider('changes')]
    public function testTheAnswerToTheFormerQuestionIsAskedAgain(OptionInputType $from, OptionInputType $to): void
    {
        [$option, $line] = $this->lineAnswered($from);

        $option->applyInputType($to)->save();

        self::assertNull($this->answerShown($option, $line));
        $this->assertRefusedAtTheOrder($line);
    }

    /**
     * @return iterable<string, array{OptionInputType, OptionInputType}>
     */
    public static function changes(): iterable
    {
        $texts = [OptionInputType::Text, OptionInputType::LongText];

        foreach (OptionInputType::cases() as $from) {
            foreach (OptionInputType::cases() as $to) {
                if ($from !== $to && [] !== array_diff([$from->value, $to->value], array_column($texts, 'value'))) {
                    yield $from->value.' to '.$to->value => [$from, $to];
                }
            }
        }
    }

    public function testALongTextTakesTheAnswerOfAShortOne(): void
    {
        [$option, $line] = $this->lineAnswered(OptionInputType::Text);

        $option->applyInputType(OptionInputType::LongText)->save();

        self::assertSame('Anna', $this->answerShown($option, $line));
        $this->order($line);
    }

    public function testAnOptionMadeMandatoryIsAskedBeforeTheOrder(): void
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, OptionInputType::Text);
        $line = $this->addToCart($this->factory->cart(), $product);
        $this->order($line);

        $option->setIsRequired(true)->save();

        $this->assertRefusedAtTheOrder($line);
    }

    public function testTheOrderGoesThroughOnceAnswered(): void
    {
        [$option, $line] = $this->lineAnswered(OptionInputType::Text);
        $option->applyInputType(OptionInputType::Date)->save();

        $this->getService(CartItemOptionsEditor::class)->replace($line, [$option->getId() => '2027-01-15']);

        self::assertSame('2027-01-15', $this->answerShown($option, $line)?->format('Y-m-d'));
        $this->order($line);
    }

    /**
     * @return array{OptionProduct, CartItem}
     */
    private function lineAnswered(OptionInputType $inputType): array
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, $inputType, choices: ['Red' => 1]);

        if (OptionInputType::File === $inputType) {
            (new OptionFile())->setOptionId($option->getId())->setToken('token-of-a-file')->setOriginalName('logo.png')->setStoredName('stored')
                ->setMimeType('image/png')->setSize(10)->save();
        }

        $answer = match ($inputType) {
            OptionInputType::Checkbox => true,
            OptionInputType::Text, OptionInputType::LongText => 'Anna',
            OptionInputType::Date => '2027-01-15',
            OptionInputType::Choice => (string) $option->choicesInOrder()[0]->getId(),
            OptionInputType::File => 'token-of-a-file',
        };

        return [$option, $this->addToCart($this->factory->cart(), $product, [$option->getId() => $answer])];
    }

    /** What the form of the cart starts from. */
    private function answerShown(OptionProduct $option, CartItem $line): mixed
    {
        $view = $this->getService(TheliaFormFactory::class)
            ->createForm(CartItemOptionsForm::getName(), FormType::class, ['cart_item_id' => $line->getId()])
            ->createView()
            ->getView()['options'][(string) $option->getId()];

        return ($view->vars['checked'] ?? null) ? true : ($view->vars['data'] ?: null);
    }

    private function assertRefusedAtTheOrder(CartItem $line): void
    {
        try {
            $this->order($line);
            self::fail('The order was taken without a valid answer.');
        } catch (OptionAnswersRefusedException $exception) {
            self::assertStringContainsString('Engraving', $exception->getMessage());
        }
    }

    /** The judgement of the options alone: no other listener writes an order. */
    private function order(CartItem $line): void
    {
        $this->getService(OrderOptionGuardListener::class)
            ->refuseInvalidOptions(new OrderEvent((new Order())->setCartId($line->getCartId())));
    }
}
