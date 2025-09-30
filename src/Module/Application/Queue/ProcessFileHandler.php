<?php

declare(strict_types=1);

namespace App\Module\Application\Queue;

use App\Module\Application\UseCase\ProcessFile;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ProcessFileHandler
{
    public function __construct(
        private readonly ProcessFile $processFile,
    ) {
    }

    public function __invoke(ProcessFileMessage $message): void
    {
        ($this->processFile)($message->fileId);
    }
}
