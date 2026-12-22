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

namespace Option\Hook;

use Option\Service\Front\AttachedOptionsService;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Thelia\Core\Event\Hook\HookRenderEvent;
use Thelia\Core\Hook\BaseHook;
use Thelia\Core\Template\Parser\ParserResolver;
use Thelia\Model\OrderQuery;

/**
 * Prints what the customer answered under the line of the option, on the documents and the
 * e-mails of an order: the line itself only names the option and its price.
 */
class DocumentOptionValueHook extends BaseHook
{
    public function __construct(
        protected AttachedOptionsService $attachedOptions,
        ?EventDispatcherInterface $dispatcher = null,
        ?ParserResolver $parserResolver = null,
    ) {
        parent::__construct($dispatcher, $parserResolver);
    }

    public static function getSubscribedHooks(): array
    {
        return [
            'invoice.product-list' => [['type' => 'pdf', 'method' => 'onDocument']],
            'delivery.product-list' => [['type' => 'pdf', 'method' => 'onDocument']],
            'email-html.order-confirmation.product-list' => [['type' => 'email', 'method' => 'onEmail']],
            'email-txt.order-confirmation.product-list' => [['type' => 'email', 'method' => 'onTextEmail']],
            'email-html.order-notification.order-product' => [['type' => 'email', 'method' => 'onEmailRow']],
            'email-txt.order-notification.order-product' => [['type' => 'email', 'method' => 'onTextEmail']],
        ];
    }

    public function onDocument(HookRenderEvent $event): void
    {
        $this->add($event, '<p class="product-meta">%s</p>');
    }

    public function onEmail(HookRenderEvent $event): void
    {
        $this->add($event, '<span style="color:#999;display:block;font-size:11px;line-height:1.2">%s</span>');
    }

    /**
     * This hook sits between two rows of the table.
     */
    public function onEmailRow(HookRenderEvent $event): void
    {
        $this->add($event, '<tr><td colspan="2" style="color:#999;font-size:11px;line-height:1.2">%s</td></tr>');
    }

    public function onTextEmail(HookRenderEvent $event): void
    {
        $value = $this->valueFor($event);

        if (null !== $value) {
            $event->add('  '.$value."\n");
        }
    }

    private function add(HookRenderEvent $event, string $markup): void
    {
        $value = $this->valueFor($event);

        if (null !== $value) {
            $event->add(\sprintf($markup, nl2br(htmlspecialchars($value, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8'))));
        }
    }

    private function valueFor(HookRenderEvent $event): ?string
    {
        // The language of the order, not of whoever prints it.
        $locale = OrderQuery::create()->findPk((int) $event->getArgument('order'))?->getLang()?->getLocale();

        return $this->attachedOptions->valueOfOptionLine((int) $event->getArgument('order_product'), $locale);
    }
}
