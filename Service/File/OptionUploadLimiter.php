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
 * Anybody may send a file before signing in: an address sends so many of them, no more. An
 * IPv6 subscriber is given a whole /64, which counts as one address.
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

        return $factory->create(self::subscriberOf($clientIp))->consume()->isAccepted();
    }

    private static function subscriberOf(string $clientIp): string
    {
        $address = @inet_pton($clientIp);

        if (false === $address || 16 !== \strlen($address)) {
            return $clientIp;
        }

        // An IPv4 address written as an IPv6 one.
        if (str_starts_with($address, str_repeat("\0", 10)."\xff\xff")) {
            return (string) inet_ntop(substr($address, 12));
        }

        return inet_ntop(substr($address, 0, 8).str_repeat("\0", 8)).'/64';
    }
}
