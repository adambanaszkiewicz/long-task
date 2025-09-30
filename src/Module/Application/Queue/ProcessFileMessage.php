<?php

declare(strict_types=1);

namespace App\Module\Application\Queue;

use App\Shared\Queue\AsynchronousMessageInterface;

final class ProcessFileMessage implements AsynchronousMessageInterface
{
    public function __construct(
        public readonly string $fileId,
    ) {
    }
}
