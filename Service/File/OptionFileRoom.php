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

use Propel\Runtime\Exception\PropelException;

/**
 * Whether the shop still takes files: anybody may send one, so the ones no cart and no order holds
 * are given so much room and no more.
 */
final readonly class OptionFileRoom
{
    public function __construct(
        private OptionFilePolicy $policy,
        private OptionFilePurger $purger,
    ) {
    }

    /**
     * @param int $size in bytes
     *
     * @throws PropelException
     */
    public function accepts(int $size): bool
    {
        if ($this->fits($size)) {
            return true;
        }

        // The purge of the shop is a scheduled command, which may not run.
        $this->purger->purge();

        return $this->fits($size);
    }

    private function fits(int $size): bool
    {
        return $this->purger->unheldVolume() + $size <= $this->policy->maxUnusedVolume();
    }
}
