<?php

declare(strict_types=1);

namespace App\Domain\Request\Services;

use App\Domain\Request\Enums\RequestTypeEnum;
use App\Domain\Request\Models\RequestMessage;
use App\Domain\Request\Repositories\RequestMessageRepository;
use App\Domain\Request\Jobs\SendRequestTelegramNotificationJob;
use Illuminate\Support\Facades\DB;

final class RequestMessageService
{
    public function __construct(
        private readonly RequestMessageRepository $repository,
    ) {}

    /**
     * Создать заявку.
     *
     * @param array<string,mixed> $data
     */
    public function create(array $data): RequestMessage
    {
        return DB::transaction(function () use ($data): RequestMessage {
            $type = RequestTypeEnum::from($data['type']);

            $meta = (array) ($data['meta'] ?? []);

            $request = $this->repository->create(
                name: (string) $data['name'],
                phone: (string) $data['phone'],
                type: $type,
                meta: $meta,
            );

            SendRequestTelegramNotificationJob::dispatch($request->id);

            return $request;
        });
    }
}
