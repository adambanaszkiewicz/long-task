<?php

declare(strict_types=1);

namespace App\Module\Domain;

final class File
{
    private ?string $resultFilepath = null;

    public function __construct(
        private string $id,
        private ProcessingStatus $status,
        private string $sourceFilepath,
    ) {
    }

    public static function pending(string $id, string $sourceFilepath): self
    {
        return new self($id, ProcessingStatus::PENDING, $sourceFilepath);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getStatus(): ProcessingStatus
    {
        return $this->status;
    }

    public function getSourceFilepath(): string
    {
        return $this->sourceFilepath;
    }

    public function getResultFilepath(): ?string
    {
        return $this->resultFilepath;
    }

    public function setResultFilepath(?string $resultFilepath): void
    {
        $this->status = ProcessingStatus::READY;
        $this->resultFilepath = $resultFilepath;
    }
}
