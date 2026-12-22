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
use Option\Exception\OptionFileRefusedException;
use Option\Model\OptionCartItemOrderProductQuery;
use Option\Model\OptionFile;
use Option\Model\OptionFileQuery;
use Option\Option;
use Option\Service\File\OptionFileAccess;
use Option\Service\File\OptionFilePolicy;
use Option\Service\File\OptionFilePurger;
use Option\Service\File\OptionFileRoom;
use Option\Service\File\OptionFileSender;
use Option\Service\File\OptionFileStorage;
use Option\Service\File\OptionUploadLimiter;
use Option\Service\Front\CartOptionRows;
use Option\Tests\Support\OptionFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Thelia\Core\Translation\Translator;
use Thelia\Test\ActionIntegrationTestCase;

/**
 * A file a visitor sends is checked, kept out of reach, read by its owner alone, and
 * removed when nobody holds it.
 */
final class OptionFileTest extends ActionIntegrationTestCase
{
    use OptionFixtures;

    private const PDF = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n";

    private string $directory;

    private OptionFileStorage $storage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->directory = sys_get_temp_dir().'/option-files-'.bin2hex(random_bytes(6));
        mkdir($this->directory);
        $this->storage = new OptionFileStorage(new OptionFilePolicy(), Translator::getInstance(), $this->directory);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->directory);

        parent::tearDown();
    }

    #[DataProvider('refusedFiles')]
    public function testAFileTheShopDoesNotTakeIsRefused(string $name, string $content): void
    {
        $option = $this->optionOf($this->product(10), OptionInputType::File);

        try {
            $this->storage->store($this->upload($name, $content), $option);
            self::fail('The file was taken.');
        } catch (OptionFileRefusedException) {
        }

        self::assertSame(0, OptionFileQuery::create()->filterByOptionId($option->getId())->count());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function refusedFiles(): iterable
    {
        yield 'an extension not accepted' => ['shell.php', self::PDF];
        yield 'a script named as a picture' => ['photo.png', '<?php echo 1;'];
        yield 'a type that is not the one of the extension' => ['photo.png', self::PDF];
        yield 'a file over the limit' => ['plan.pdf', self::PDF.str_repeat('a', OptionFilePolicy::DEFAULT_MAX_SIZE_MB * 1024 * 1024)];
        yield 'an empty file' => ['plan.pdf', ''];
    }

    public function testNothingOfTheNameGivenReachesTheDisk(): void
    {
        $file = $this->storedFile('../../évil/plan.pdf');

        self::assertSame('plan.pdf', $file->getOriginalName());
        self::assertMatchesRegularExpression('/^[a-f0-9]{32}$/', basename($this->storage->path($file)));
        self::assertFileExists($this->storage->path($file));
    }

    public function testTheShopKeepsTheFilesOutOfThePublicDirectory(): void
    {
        $path = $this->getService(OptionFileStorage::class)->path((new OptionFile())->setStoredName('abc'));

        self::assertStringStartsWith(THELIA_LOCAL_DIR, $path);
        self::assertStringNotContainsString(\DIRECTORY_SEPARATOR.'public'.\DIRECTORY_SEPARATOR, $path);
    }

    public function testOnlyTheCartThenTheCustomerOfTheOrderReadTheFile(): void
    {
        [$product, $file, $option] = $this->productWithAFile();
        $access = new OptionFileAccess();
        $owner = $this->factory->customer($this->factory->customerTitle());
        $other = $this->factory->customer($this->factory->customerTitle());

        self::assertFalse($access->isGranted($file, (int) $owner->getId(), 1), 'a file nobody holds yet is read by nobody');

        $cart = $this->factory->cart();
        $line = $this->addToCart($cart, $product, [$option->getId() => $file->getToken()]);

        self::assertTrue($access->isGranted($file, null, (int) $cart->getId()));
        self::assertFalse($access->isGranted($file, null, null));
        self::assertFalse($access->isGranted($file, (int) $other->getId(), (int) $cart->getId() + 1));

        $orderProduct = $this->factory->orderProduct($this->factory->order($owner));
        OptionCartItemOrderProductQuery::create()->findOneByCartItemOptionId($line->getId())
            ->setOrderProductId($orderProduct->getId())
            ->save();

        self::assertTrue($access->isGranted($file, (int) $owner->getId(), null));
        self::assertFalse($access->isGranted($file, (int) $other->getId(), (int) $cart->getId()), 'the order alone tells whose file it is');
    }

    public function testOnlyTheOldFilesNobodyHoldsArePurged(): void
    {
        [$product, $held, $option] = $this->productWithAFile();
        $this->addToCart($this->factory->cart(), $product, [$option->getId() => $held->getToken()]);
        $orphan = $this->storedFile('orphan.pdf');
        $recent = $this->storedFile('recent.pdf');

        foreach ([$held, $orphan] as $file) {
            OptionFileQuery::create()->filterById($file->getId())->update(['CreatedAt' => new \DateTime('-10 days')]);
        }

        $purger = new OptionFilePurger($this->storage);

        self::assertSame(1, $purger->purge(dryRun: true));
        self::assertFileExists($this->storage->path($orphan), 'a dry run removes nothing');

        self::assertSame(1, $purger->purge());
        self::assertFileDoesNotExist($this->storage->path($orphan));
        self::assertFileExists($this->storage->path($held));
        self::assertFileExists($this->storage->path($recent));
    }

    public function testAFileLeftByARemovedLineIsPurged(): void
    {
        [$product, $file, $option] = $this->productWithAFile();
        $line = $this->addToCart($this->factory->cart(), $product, [$option->getId() => $file->getToken()]);
        $line->delete();
        OptionFileQuery::create()->filterById($file->getId())->update(['CreatedAt' => new \DateTime('-10 days')]);

        self::assertSame(1, (new OptionFilePurger($this->storage))->purge());
        self::assertFileDoesNotExist($this->storage->path($file));
    }

    public function testAFileNeverPutInACartIsPurgedAfterTwoHours(): void
    {
        [$product, $left, $option] = $this->productWithAFile();
        $this->addToCart($this->factory->cart(), $product, [$option->getId() => $left->getToken()])->delete();
        $unused = $this->storedFile('unused.pdf');
        $recent = $this->storedFile('recent.pdf');

        foreach ([[$left, '-3 hours'], [$unused, '-3 hours'], [$recent, '-1 hour']] as [$file, $age]) {
            OptionFileQuery::create()->filterById($file->getId())->update(['CreatedAt' => new \DateTime($age)]);
        }

        self::assertSame(1, (new OptionFilePurger($this->storage))->purge());
        self::assertFileDoesNotExist($this->storage->path($unused));
        self::assertFileExists($this->storage->path($recent));
        self::assertFileExists($this->storage->path($left), 'the customer may put the line back');
    }

    public function testTheFilesWithoutAnOrderNeverTakeMoreThanTheLimitOfTheShop(): void
    {
        Option::setConfigValue(OptionFilePolicy::CONFIG_MAX_UNUSED_VOLUME, '1');
        $purger = new OptionFilePurger($this->storage);
        $room = new OptionFileRoom(new OptionFilePolicy(), $purger);
        $megabyte = 1024 * 1024;
        $waiting = $this->storedFile('waiting.pdf');
        OptionFileQuery::create()->filterById($waiting->getId())->update(['Size' => $megabyte]);

        self::assertFalse($room->accepts(1), 'a waiting file takes all the room');
        self::assertFileExists($this->storage->path($waiting));

        OptionFileQuery::create()->filterById($waiting->getId())->update(['CreatedAt' => new \DateTime('-3 hours')]);

        self::assertTrue($room->accepts($megabyte), 'the old files make room');
        self::assertFileDoesNotExist($this->storage->path($waiting));
        self::assertFalse($room->accepts($megabyte + 1));
    }

    public function testAFileOfACartWithoutOrderCountsInTheLimitOfTheShop(): void
    {
        Option::setConfigValue(OptionFilePolicy::CONFIG_MAX_UNUSED_VOLUME, '1');
        $room = new OptionFileRoom(new OptionFilePolicy(), new OptionFilePurger($this->storage));
        [$product, $file, $option] = $this->productWithAFile();
        $line = $this->addToCart($this->factory->cart(), $product, [$option->getId() => $file->getToken()]);
        OptionFileQuery::create()->filterById($file->getId())->update(['Size' => 1024 * 1024]);

        self::assertFalse($room->accepts(1), 'a cart costs a visitor nothing');

        $orderProduct = $this->factory->orderProduct($this->factory->order($this->factory->customer($this->factory->customerTitle())));
        $this->getService(CartOptionRows::class)->copyToOrder((int) $line->getId(), (int) $orderProduct->getId());

        self::assertTrue($room->accepts(1), 'the files of an order are kept whatever they take');
    }

    public function testAnAddressIsGivenItsOwnShareOfTheRoom(): void
    {
        Option::setConfigValue(OptionFilePolicy::CONFIG_MAX_SENDER_VOLUME, '1');
        $room = new OptionFileRoom(new OptionFilePolicy(), new OptionFilePurger($this->storage));
        $sender = $this->getService(OptionFileSender::class);
        $option = $this->optionOf($this->product(10), OptionInputType::File);
        $file = $this->storage->store($this->upload('plan.pdf', self::PDF), $option, $sender->fingerprint('2001:db8:1:2::1'));
        OptionFileQuery::create()->filterById($file->getId())->update(['Size' => 1024 * 1024]);

        self::assertFalse($room->acceptsFrom($sender->fingerprint('2001:db8:1:2:ffff::1'), 1), 'the same /64');
        self::assertTrue($room->acceptsFrom($sender->fingerprint('2001:db8:1:3::1'), 1), 'another address still sends');
        self::assertStringNotContainsString('2001', (string) $file->getSender(), 'the address itself is not kept');

        OptionFileQuery::create()->filterById($file->getId())->update(['CreatedAt' => new \DateTime('-25 hours')]);
        self::assertTrue($room->acceptsFrom($sender->fingerprint('2001:db8:1:2::1'), 1));
    }

    public function testAnAddressSendsSoManyFilesAndAnIpv6NetworkIsOneAddress(): void
    {
        $limiter = new OptionUploadLimiter(new ArrayAdapter());

        for ($sent = 1; $sent <= 20; ++$sent) {
            self::assertTrue($limiter->accepts('2001:db8:1:2::'.dechex($sent)));
            self::assertTrue($limiter->accepts('::ffff:192.0.2.1'));
        }

        self::assertFalse($limiter->accepts('2001:db8:1:2:ffff::1'), 'the same /64');
        self::assertTrue($limiter->accepts('2001:db8:1:3::1'), 'another /64');
        self::assertFalse($limiter->accepts('192.0.2.1'), 'the same address, written as IPv4');
        self::assertTrue($limiter->accepts('192.0.2.2'));
    }

    /**
     * @return array{\Thelia\Model\Product, OptionFile, \Option\Model\OptionProduct}
     */
    private function productWithAFile(): array
    {
        $product = $this->product(10);
        $option = $this->optionOf($product, OptionInputType::File);

        return [$product, $this->storage->store($this->upload('plan.pdf', self::PDF), $option), $option];
    }

    private function storedFile(string $name): OptionFile
    {
        return $this->storage->store($this->upload($name, self::PDF), $this->optionOf($this->product(10), OptionInputType::File));
    }

    private function upload(string $name, string $content): UploadedFile
    {
        $path = tempnam($this->directory, 'upload');
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, test: true);
    }
}
