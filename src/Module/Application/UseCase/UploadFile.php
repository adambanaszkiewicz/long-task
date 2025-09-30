<?php

declare(strict_types=1);

namespace App\Module\Application\UseCase;

use App\Module\Application\Queue\ProcessFileMessage;
use App\Module\Domain\File;
use App\Module\Domain\FileRepositoryInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

final class UploadFile
{
    public function __construct(
        private readonly FileRepositoryInterface $fileRepository,
        private readonly MessageBusInterface $messageBus,
    ) {
    }

    public function __invoke(\SplFileInfo $inputFile): void
    {
        // Here we sould store this file into some storage for future async processing.

        $file = File::pending(Uuid::v4()->toString(), $inputFile->getPathname());

        $this->fileRepository->save($file);

        $this->messageBus->dispatch(new ProcessFileMessage($file->getId()));
    }
}
