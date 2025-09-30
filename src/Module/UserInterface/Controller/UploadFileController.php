<?php

declare(strict_types=1);

namespace App\Module\UserInterface\Controller;

use App\Module\Application\UseCase\UploadFile;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use FOS\RestBundle\View\View;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UploadFileController extends AbstractFOSRestController
{
    private const ALLOWED_MIME_TYPES = [
        'text/csv',
        'application/csv',
        'application/json',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.oasis.opendocument.spreadsheet',
    ];

    #[Route(
        path: '/files',
        name: 'api.post.files',
        methods: Request::METHOD_POST,
    )]
    #[OA\Post(
        summary: 'Upload file',
        tags: ['Files'],
        requestBody: new OA\RequestBody(
            description: 'File content',
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['file'],
                    properties: [
                        new OA\Property(
                            property: 'file',
                            description: 'File to upload (CSV, JSON, XLSX, ODS)',
                            type: 'string',
                            format: 'binary'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        responses: [
            new OA\Response(response: Response::HTTP_ACCEPTED, description: 'File accepted to processing'),
            new OA\Response(response: Response::HTTP_BAD_REQUEST, description: 'Bad request'),
            new OA\Response(response: Response::HTTP_UNSUPPORTED_MEDIA_TYPE, description: 'Unsupported media type'),
            new OA\Response(response: Response::HTTP_UNPROCESSABLE_ENTITY, description: 'Invalid request parameters'),
            new OA\Response(response: Response::HTTP_INTERNAL_SERVER_ERROR, description: 'Internal server error'),
        ],
    )]
    public function __invoke(
        UploadFile $uploadFile,
        Request $request,
    ): View {
        /** @var UploadedFile|null $uploadedFile */
        $uploadedFile = $request->files->get('file');

        if (!$uploadedFile instanceof UploadedFile) {
            return $this->view(['error' => 'No file uploaded'], Response::HTTP_BAD_REQUEST);
        }

        if (!$uploadedFile->isValid()) {
            return $this->view(['error' => 'File upload error'], Response::HTTP_BAD_REQUEST);
        }

        $mimeType = $uploadedFile->getMimeType();
        if (!\in_array($mimeType, self::ALLOWED_MIME_TYPES, true)) {
            return $this->view(
                ['error' => 'Unsupported file type. Allowed: CSV, JSON, XLSX, ODS'],
                Response::HTTP_UNSUPPORTED_MEDIA_TYPE
            );
        }

        $uploadFile(new \SplFileInfo($uploadedFile->getPathname()));

        return $this->view([], Response::HTTP_ACCEPTED);
    }
}
