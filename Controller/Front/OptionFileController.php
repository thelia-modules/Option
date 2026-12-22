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

namespace Option\Controller\Front;

use Option\Enum\OptionInputType;
use Option\Exception\OptionFileRefusedException;
use Option\Model\OptionFileQuery;
use Option\Model\OptionProduct;
use Option\Model\OptionProductQuery;
use Option\Option;
use Option\Service\File\OptionFileAccess;
use Option\Service\File\OptionFileResponder;
use Option\Service\File\OptionFileRoom;
use Option\Service\File\OptionFileSender;
use Option\Service\File\OptionFileStorage;
use Option\Service\File\OptionUploadLimiter;
use Propel\Runtime\ActiveQuery\Criteria;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Controller\Front\BaseFrontController;
use Thelia\Core\HttpFoundation\Session\Session;
use Thelia\Model\Customer;

/**
 * The files customers attach to an option.
 *
 * Sending one needs no session token: it changes nothing but a file nobody holds, whose
 * token only the caller is given.
 */
final class OptionFileController extends BaseFrontController
{
    #[Route('/option/{optionId}/file', name: 'option_file_upload', requirements: ['optionId' => '\d+'], methods: ['POST'])]
    #[Route('/api/front/options/{optionId}/files', name: 'option_api_file_upload', requirements: ['optionId' => '\d+'], methods: ['POST'])]
    public function upload(
        int $optionId,
        Request $request,
        OptionFileStorage $storage,
        OptionUploadLimiter $limiter,
        OptionFileRoom $room,
        OptionFileSender $fileSender,
        TranslatorInterface $translator,
    ): Response {
        $option = OptionProductQuery::create()
            ->useProductQuery()
                ->filterByVisible(1)
            ->endUse()
            ->useProductAvailableOptionQuery()
                ->filterByProductId(null, Criteria::ISNOTNULL)
            ->endUse()
            ->findOneById($optionId);

        if (!$option instanceof OptionProduct || OptionInputType::File !== $option->resolveInputType()) {
            throw new NotFoundHttpException('No option takes a file here.');
        }

        if (!$limiter->accepts((string) $request->getClientIp())) {
            return $this->refusal(
                $translator->trans('Too many files sent, please try again in a few minutes.', [], Option::DOMAIN_NAME),
                Response::HTTP_TOO_MANY_REQUESTS,
            );
        }

        $upload = $request->files->get('file');

        if (!$upload instanceof UploadedFile) {
            return $this->refusal($translator->trans('This file could not be received, please try again.', [], Option::DOMAIN_NAME));
        }

        $size = $upload->isValid() ? (int) $upload->getSize() : 0;
        $sender = $fileSender->fingerprint((string) $request->getClientIp());

        if (!$room->acceptsFrom($sender, $size)) {
            return $this->refusal(
                $translator->trans('You have sent too many files today, please try again tomorrow.', [], Option::DOMAIN_NAME),
                Response::HTTP_TOO_MANY_REQUESTS,
            );
        }

        if (!$room->accepts($size)) {
            return $this->refusal(
                $translator->trans('The shop cannot receive a file at the moment, please try again later.', [], Option::DOMAIN_NAME),
                Response::HTTP_SERVICE_UNAVAILABLE,
            );
        }

        try {
            $file = $storage->store($upload, $option, $sender);
        } catch (OptionFileRefusedException $exception) {
            return $this->refusal($exception->getMessage());
        }

        return new JsonResponse(
            ['token' => $file->getToken(), 'name' => $file->getOriginalName(), 'size' => $file->getSize()],
            Response::HTTP_CREATED,
        );
    }

    #[Route('/option/file/{token}', name: 'option_file_download', requirements: ['token' => '[a-f0-9]{64}'], methods: ['GET'])]
    public function download(
        string $token,
        Request $request,
        OptionFileAccess $access,
        OptionFileResponder $responder,
    ): Response {
        $file = OptionFileQuery::create()->findOneByToken($token);
        $session = $request->hasSession() ? $request->getSession() : null;
        $customer = $session instanceof Session ? $session->getCustomerUser() : null;
        $cartId = $session?->get(Session::SESSION_CART_ID_NAME);

        // One answer for a file that does not exist and for the file of somebody else.
        if (null === $file || !$access->isGranted(
            $file,
            $customer instanceof Customer ? (int) $customer->getId() : null,
            null === $cartId ? null : (int) $cartId,
        )) {
            throw new NotFoundHttpException('File not found.');
        }

        return $responder->respond($file) ?? throw new NotFoundHttpException('File not found.');
    }

    private function refusal(string $message, int $status = Response::HTTP_UNPROCESSABLE_ENTITY): JsonResponse
    {
        return new JsonResponse(['error' => $message], $status);
    }
}
