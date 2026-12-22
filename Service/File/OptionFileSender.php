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

use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Who sends a file, before anybody signs in: an address. An IPv6 subscriber is given a whole
 * /64, which counts as one address.
 */
final readonly class OptionFileSender
{
    public function __construct(
        #[\SensitiveParameter]
        #[Autowire('%kernel.secret%')]
        private string $secret,
    ) {
    }

    /**
     * What a file keeps of the address it came from, removed with it. Keyed: the IPv4 addresses
     * are few enough to be found back from a plain hash.
     */
    public function fingerprint(string $clientIp): string
    {
        return hash_hmac('sha256', 'option_file:'.self::addressOf($clientIp), $this->secret);
    }

    public static function addressOf(string $clientIp): string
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
