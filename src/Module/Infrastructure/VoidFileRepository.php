<?php

declare(strict_types=1);

namespace App\Module\Infrastructure;

use App\Module\Domain\File;
use App\Module\Domain\FileRepositoryInterface;
use App\Module\Domain\ProcessingStatus;

final class VoidFileRepository implements FileRepositoryInterface
{
    public function get(string $id): File
    {
        // Void implementation
        return new File($id, ProcessingStatus::PENDING, '');
    }

    public function save(File $file): void
    {
        // Void implementation
    }
}
