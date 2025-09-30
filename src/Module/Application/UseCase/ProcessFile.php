<?php

declare(strict_types=1);

namespace App\Module\Application\UseCase;

use App\Module\Domain\FileProcessingService;
use App\Module\Domain\FileRepositoryInterface;
use App\Module\Domain\ProcessingStatus;

final class ProcessFile
{
    public function __construct(
        private readonly FileRepositoryInterface $fileRepository,
        private readonly FileProcessingService $fileProcessingService,
    ) {
    }

    public function __invoke(string $fileId): void
    {
        $file = $this->fileRepository->get($fileId);

        if ($file->getStatus() !== ProcessingStatus::PENDING) {
            // Here should be some custom exception thrown
            throw new \RuntimeException('File already processed');
        }

        $inputFile = new \SplFileInfo($file->getSourceFilepath());

        if (!$inputFile->isFile() || !$inputFile->isReadable()) {
            throw new \RuntimeException('File not accessible for processing');
        }

        $resultFile = $this->fileProcessingService->processFile($inputFile);

        $file->setResultFilepath($resultFile->getPathname());

        $this->fileRepository->save($file);
    }
}
