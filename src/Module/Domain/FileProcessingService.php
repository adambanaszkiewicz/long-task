<?php

declare(strict_types=1);

namespace App\Module\Domain;

final class FileProcessingService
{
    public function processFile(\SplFileInfo $file): \SplFileInfo
    {
        // Processing the file, it takes loooooong time...
        sleep(120);

        return new \SplFileInfo($file->getPathname());
    }
}
