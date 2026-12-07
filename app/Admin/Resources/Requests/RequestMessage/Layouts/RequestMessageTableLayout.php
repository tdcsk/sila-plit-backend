<?php

declare(strict_types=1);

namespace App\Admin\Resources\Requests\RequestMessage\Layouts;

use App\Domain\Request\Enums\RequestTypeEnum;
use App\Domain\Request\Models\RequestMessage;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

final class RequestMessageTableLayout extends Table
{
    protected $target = 'requests';

    protected function columns(): iterable
    {
        return [

            TD::make('id', 'ID')
                ->filter(TD::FILTER_TEXT)
                ->sort(),

            TD::make('name', __('platform.requests.fields.name'))
                ->filter(TD::FILTER_TEXT),

            TD::make('phone', __('platform.requests.fields.phone'))
                ->filter(TD::FILTER_TEXT),

            TD::make('type', __('platform.requests.fields.type'))
                ->render(fn (RequestMessage $request) =>
                    $request->type->label()
                )
                ->filter(
                    TD::FILTER_SELECT,
                    collect(RequestTypeEnum::cases())
                        ->mapWithKeys(fn (RequestTypeEnum $s) => [
                            $s->value => $s->label(),
                        ])
                        ->toArray()
                ),

            TD::make('created_at', __('platform.common.created_at'))
                ->render(fn (RequestMessage $request) =>
                    $request->created_at?->format('d.m.Y H:i')
                )
                ->filter(TD::FILTER_DATE_RANGE),

            TD::make('is_send_telegram', __('platform.requests.fields.is_send_telegram'))
                ->render(fn (RequestMessage $request) =>
                    $request->is_send_telegram ? __('platform.common.yes')
                        : __('platform.common.no'))
                ->sort(),
            TD::make('is_send_email', __('platform.requests.fields.is_send_email'))
                ->render(fn (RequestMessage $request) =>
                    $request->is_send_email ? __('platform.common.yes')
                        : __('platform.common.no'))
                ->sort(),

            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (RequestMessage $request) =>
                    Link::make(__('platform.common.view'))
                        ->route('platform.requests.view', $request)
                        ->icon('bs.eye')
                ),
        ];
    }
}
