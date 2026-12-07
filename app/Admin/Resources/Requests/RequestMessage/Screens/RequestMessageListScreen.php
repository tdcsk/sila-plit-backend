<?php

declare(strict_types=1);

namespace App\Admin\Resources\Requests\RequestMessage\Screens;

use App\Domain\Request\Models\RequestMessage;
use App\Admin\Resources\Requests\RequestMessage\Layouts\RequestMessageTableLayout;
use Orchid\Screen\Screen;

final class RequestMessageListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.requests.view'];
    }

    public function name(): ?string
    {
        return __('platform.requests.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.requests.screens.list.description');
    }

    public function query(): array
    {
        return [
            'requests' => RequestMessage::query()
                ->filters()
                ->orderByDesc('id')
                ->paginate(),
        ];
    }

    public function layout(): array
    {
        return [
            RequestMessageTableLayout::class,
        ];
    }
}
