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

namespace Option\Service\File;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\RateLimiter\Storage\CacheStorage;

/**
 * Anybody may send a file before signing in: an address sends so many of them, no more.
 */
final readonly class OptionUploadLimiter
{
    private const LIMIT = 20;

    private const INTERVAL = '10 minutes';

    public function __construct(
        private CacheItemPoolInterface $cache,
    ) {
    }

    public function accepts(string $clientIp): bool
    {
        $factory = new RateLimiterFactory(
            ['id' => 'option_file_upload', 'policy' => 'sliding_window', 'limit' => self::LIMIT, 'interval' => self::INTERVAL],
            new CacheStorage($this->cache),
        );

        return $factory->create(OptionFileSender::addressOf($clientIp))->consume()->isAccepted();
    }
}
