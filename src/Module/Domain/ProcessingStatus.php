<?php

declare(strict_types=1);

namespace App\Module\Domain;

enum ProcessingStatus: string
{
    case PENDING = 'pending';
    case READY = 'ready';
}
