<?php

declare(strict_types=1);

namespace App\Module\Domain;

interface FileRepositoryInterface
{
    public function get(string $id): File;

    public function save(File $file): void;
}
