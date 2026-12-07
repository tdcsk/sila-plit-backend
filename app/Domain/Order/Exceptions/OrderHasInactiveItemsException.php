<?php

declare(strict_types=1);

namespace App\Domain\Order\Exceptions;

use App\Domain\Order\DTO\OrderPreviewDTO;
use RuntimeException;

final class OrderHasInactiveItemsException extends RuntimeException
{
    public function __construct(
        public readonly OrderPreviewDTO $preview,
    ) {
        parent::__construct('Order contains inactive items');
    }
}
