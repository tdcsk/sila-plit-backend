<?php

declare(strict_types=1);

namespace App\Admin\Resources\Requests\RequestMessage\Screens;

use App\Domain\Request\Models\RequestMessage;
use App\Admin\Resources\Requests\RequestMessage\Legends\RequestMessageInfoLegendLayout;
use Orchid\Screen\Screen;

final class RequestMessageViewScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.requests.view'];
    }

    public function query(RequestMessage $request): array
    {
        return [
            'request' => $request,
        ];
    }

    public function name(): ?string
    {
        return __('platform.requests.screens.view.title');
    }

    public function layout(): array
    {
        return [
            new RequestMessageInfoLegendLayout(
                request()->route('request')
            ),
        ];
    }
}
