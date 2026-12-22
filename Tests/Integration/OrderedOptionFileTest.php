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
use Option\Hook\DocumentOptionValueHook;
use Option\Model\OptionCartItemOrderProduct;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Model\OptionFile;
use Option\Model\OptionFileQuery;
use Option\Service\File\OptionFileStorage;
use Option\Service\Front\OptionAnswer;
use Option\Service\Front\OptionOrderProductService;
use Option\Tests\Support\OptionFixtures;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Thelia\Core\Event\Hook\HookRenderEvent;
use Thelia\Model\Customer;
use Thelia\Model\Order;
use Thelia\Test\FixtureFactory;
use Thelia\Test\WebIntegrationTestCase;
use Thelia\Tests\Support\BackOffice\AdminSessionInjector;
use Thelia\Tests\Support\Flexy\CustomerSessionInjector;

/**
 * From the visitor who sends the file to the merchant who prepares the order.
 */
final class OrderedOptionFileTest extends WebIntegrationTestCase
{
    use OptionFixtures;

    private FixtureFactory $factory;

    private AdminSessionInjector $adminSession;

    private CustomerSessionInjector $customerSession;

    private ?OptionFile $file = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->factory = new FixtureFactory($this->getPropelConnection());
        // The number of files an address sends is counted from one run to the next.
        $this->client->setServerParameter('REMOTE_ADDR', long2ip(random_int(0x0A000000, 0x0AFFFFFF)));
        $this->adminSession = new AdminSessionInjector();
        $this->customerSession = new CustomerSessionInjector();
        $this->getService(EventDispatcherInterface::class)->addSubscriber($this->adminSession);
        $this->getService(EventDispatcherInterface::class)->addSubscriber($this->customerSession);
    }

    protected function tearDown(): void
    {
        $this->adminSession->clear();
        $this->customerSession->clear();

        if (null !== $this->file) {
            @unlink($this->getService(OptionFileStorage::class)->path($this->file));
        }

        parent::tearDown();
    }

    public function testTheCustomerOfTheOrderAloneDownloadsTheFile(): void
    {
        $owner = $this->customer();
        $this->orderWithAFile($owner);

        self::assertSame(404, $this->downloadStatus(), 'a visitor');

        $this->customerSession->setCustomer($this->customer());
        self::assertSame(404, $this->downloadStatus(), 'another customer');

        $this->customerSession->setCustomer($owner);
        self::assertSame(200, $this->downloadStatus(), 'the customer of the order');

        $headers = $this->client->getResponse()->headers;
        self::assertStringStartsWith('attachment', (string) $headers->get('Content-Disposition'));
        self::assertSame('nosniff', $headers->get('X-Content-Type-Options'));
    }

    public function testTheMerchantDownloadsTheFileFromTheOrderSheet(): void
    {
        $order = $this->orderWithAFile($this->customer());
        $path = '/admin/option/file/'.$this->file->getId();

        $this->client->request('GET', $path);
        self::assertNotSame(200, $this->client->getResponse()->getStatusCode(), 'signed out');

        $admin = $this->factory->admin();
        $admin->eraseCredentials();
        $this->adminSession->setAdmin($admin);

        $crawler = $this->client->request('GET', '/admin/order/update/'.$order->getId());
        self::assertSame('plan.pdf', $crawler->filter('[data-testid="order-item-options"] a[href$="'.$path.'"]')->text());

        $this->client->request('GET', $path);
        self::assertSame(200, $this->client->getResponse()->getStatusCode());
    }

    public function testTheDocumentsPrintTheAnswerUnderTheLineOfTheOption(): void
    {
        $order = $this->orderWithAFile($this->customer());
        $optionLineId = OptionCartItemOrderProductQuery::create()->findOneByOptionFileId($this->file->getId())->getOptionOrderProductId();

        foreach (['onDocument', 'onEmail', 'onEmailRow', 'onTextEmail'] as $method) {
            $event = new HookRenderEvent('any', ['order' => $order->getId(), 'order_product' => $optionLineId]);
            $this->getService(DocumentOptionValueHook::class)->{$method}($event);
            self::assertStringContainsString('plan.pdf', implode('', $event->get()), $method);
        }
    }

    public function testAnOptionThatTakesNoFileReceivesNone(): void
    {
        $option = $this->optionOf($this->product(10), OptionInputType::Text);

        $this->client->request('POST', '/option/'.$option->getId().'/file', files: ['file' => $this->upload()]);

        self::assertSame(404, $this->client->getResponse()->getStatusCode());
    }

    public function testAnAddressThatSentTooMuchIsRefusedAlone(): void
    {
        $option = $this->optionOf($this->product(10), OptionInputType::File);
        $path = '/option/'.$option->getId().'/file';
        $this->client->request('POST', $path, files: ['file' => $this->upload()]);
        $this->file = OptionFileQuery::create()->findOneByToken(json_decode((string) $this->client->getResponse()->getContent(), true)['token']);
        OptionFileQuery::create()->filterById($this->file->getId())->update(['Size' => 50 * 1024 ** 2]);

        $this->client->request('POST', $path, files: ['file' => $this->upload()]);
        self::assertSame(429, $this->client->getResponse()->getStatusCode());
        self::assertSame('You have sent too many files today, please try again tomorrow.', json_decode((string) $this->client->getResponse()->getContent(), true)['error']);

        $this->client->request('POST', $path, files: ['file' => $this->upload()], server: ['REMOTE_ADDR' => '192.0.2.'.random_int(1, 254)]);
        self::assertSame(201, $this->client->getResponse()->getStatusCode());
        $this->getService(OptionFileStorage::class)->delete(OptionFileQuery::create()->findOneByToken(json_decode((string) $this->client->getResponse()->getContent(), true)['token']));
    }

    public function testAFileIsRefusedWhenTooManyWait(): void
    {
        $option = $this->optionOf($this->product(10), OptionInputType::File);
        $this->client->request('POST', '/option/'.$option->getId().'/file', files: ['file' => $this->upload()]);
        $this->file = OptionFileQuery::create()->findOneByToken(json_decode((string) $this->client->getResponse()->getContent(), true)['token']);
        OptionFileQuery::create()->filterById($this->file->getId())->update(['Size' => 1024 ** 3, 'Sender' => null]);

        $this->client->request('POST', '/option/'.$option->getId().'/file', files: ['file' => $this->upload()]);

        self::assertSame(503, $this->client->getResponse()->getStatusCode());
        self::assertSame('The shop cannot receive a file at the moment, please try again later.', json_decode((string) $this->client->getResponse()->getContent(), true)['error']);
        self::assertSame(1, OptionFileQuery::create()->filterByOptionId($option->getId())->count());
    }

    private function orderWithAFile(Customer $customer): Order
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, OptionInputType::File, 5);

        $this->client->request('POST', '/option/'.$option->getId().'/file', files: ['file' => $this->upload()]);
        self::assertSame(201, $this->client->getResponse()->getStatusCode(), (string) $this->client->getResponse()->getContent());
        $token = json_decode((string) $this->client->getResponse()->getContent(), true)['token'];
        $this->file = OptionFileQuery::create()->findOneByToken($token);

        $order = $this->factory->order($customer);
        $orderProduct = $this->factory->orderProduct($order, ['productRef' => $product->getRef()]);
        $orderProduct->setProductRef($product->getRef())->save();

        (new OptionCartItemOrderProduct())
            ->setOrderProductId($orderProduct->getId())
            ->setProductAvailableOptionId($option->getProductAvailableOptions()->getFirst()->getId())
            ->setCustomizationData(json_encode(OptionAnswer::toRow($option, $token, 'en_US')))
            ->setOptionFileId($this->file->getId())
            ->setPrice('5')
            ->setTaxedPrice('5')
            ->setQuantity('1')
            ->save();

        $this->getService(OptionOrderProductService::class)->handleOrderProduct($orderProduct);

        return $order;
    }

    private function downloadStatus(): int
    {
        $this->client->request('GET', '/option/file/'.$this->file->getToken());

        return $this->client->getResponse()->getStatusCode();
    }

    private function customer(): Customer
    {
        return $this->factory->customer($this->factory->customerTitle());
    }

    private function upload(): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'option');
        file_put_contents($path, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n");

        return new UploadedFile($path, 'plan.pdf', test: true);
    }
}
