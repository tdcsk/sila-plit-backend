<?php

declare(strict_types=1);

namespace App\Domain\Order\Exceptions;

use RuntimeException;

final class OrderIsEmptyException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Order is empty');
    }
}
