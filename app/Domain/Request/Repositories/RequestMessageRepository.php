<?php

declare(strict_types=1);

namespace App\Domain\Request\Repositories;

use App\Domain\Request\Enums\RequestTypeEnum;
use App\Domain\Request\Models\RequestMessage;

final class RequestMessageRepository
{
    /**
     * Создать заявку определённого типа.
     *
     * @param array<string,mixed> $data
     */
    public function create(
        string $name,
        string $phone,
        RequestTypeEnum $type,
        array $meta = []
    ): RequestMessage {
        return RequestMessage::query()->create([
            'name'  => $name,
            'phone' => $phone,
            'type'  => $type,
            'meta'  => $meta,
        ]);
    }
}
