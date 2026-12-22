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

use Option\Model\OptionFileQuery;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Exception\PropelException;

/**
 * Whether the shop still takes files: anybody may send one, so the ones no order holds are
 * given so much room and no more, and one address cannot take it all.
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

    /**
     * @param string $sender see OptionFileSender::fingerprint()
     * @param int    $size   in bytes
     *
     * @throws PropelException
     */
    public function acceptsFrom(string $sender, int $size): bool
    {
        $sent = (int) OptionFileQuery::create()
            ->filterBySender($sender)
            ->filterByCreatedAt(new \DateTimeImmutable('-24 hours'), Criteria::GREATER_EQUAL)
            ->withColumn('SUM(option_file.size)', 'volume')
            ->select(['volume'])
            ->findOne();

        return $sent + $size <= $this->policy->maxSenderVolume();
    }

    private function fits(int $size): bool
    {
        return $this->purger->unorderedVolume() + $size <= $this->policy->maxUnusedVolume();
    }
}
