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

use Option\Model\OptionFile;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends a file a customer attached: always downloaded, never displayed, never cached by a proxy.
 */
final readonly class OptionFileResponder
{
    public function __construct(
        private OptionFileStorage $storage,
    ) {
    }

    /**
     * @return Response|null null when the file is no longer on the disk
     */
    public function respond(OptionFile $file): ?Response
    {
        $path = $this->storage->path($file);

        if (!is_file($path)) {
            return null;
        }

        $name = (string) $file->getOriginalName();
        $fallback = (string) preg_replace('/[^A-Za-z0-9._-]+/', '_', $name);

        $response = new BinaryFileResponse($path, public: false);
        $response->headers->set('Content-Type', 'application/octet-stream');
        $response->headers->set('Content-Disposition', HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $name, $fallback));
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
}
