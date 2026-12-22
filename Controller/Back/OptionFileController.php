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

namespace Option\Controller\Back;

use Option\Model\OptionFileQuery;
use Option\Service\File\OptionFileResponder;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Thelia\Controller\Admin\BaseAdminController;
use Thelia\Core\Security\AccessManager;
use Thelia\Core\Security\Resource\AdminResources;

final class OptionFileController extends BaseAdminController
{
    /**
     * Under the right to read the orders, not the one to manage the module: the file is
     * for whoever prepares the order.
     */
    #[Route('/admin/option/file/{fileId}', name: 'admin_option_file_download', requirements: ['fileId' => '\d+'], methods: ['GET'])]
    public function download(int $fileId, OptionFileResponder $responder): Response
    {
        if (null !== $response = $this->checkAuth(AdminResources::ORDER, [], AccessManager::VIEW)) {
            return $response;
        }

        $file = OptionFileQuery::create()->findPk($fileId);

        return (null === $file ? null : $responder->respond($file)) ?? $this->pageNotFound();
    }
}
