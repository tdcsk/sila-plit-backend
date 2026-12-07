<?php

declare(strict_types=1);

namespace App\Admin\Resources\Requests\RequestMessage\Legends;

use App\Domain\Request\Models\RequestMessage;
use Orchid\Screen\Layouts\Legend;
use Orchid\Screen\Sight;

final class RequestMessageInfoLegendLayout extends Legend
{
    protected $target = 'request';

    protected $title = '';

    public function __construct(
        private readonly RequestMessage $requestMessage,
    ) {
        $this->title = __('platform.requests.blocks.info.title');
    }

    protected function columns(): iterable
    {
        return [

            Sight::make('id', __('platform.requests.fields.id')),

            Sight::make('name', __('platform.requests.fields.name')),

            Sight::make('phone', __('platform.requests.fields.phone')),

            Sight::make('is_send_telegram', __('platform.requests.fields.is_send_telegram'))
                ->render(fn () =>
                    $this->requestMessage->is_send_telegram ? __('platform.common.yes')
                        : __('platform.common.no')),
            Sight::make('is_send_email', __('platform.requests.fields.is_send_email'))
                ->render(fn () =>
                    $this->requestMessage->is_send_email ? __('platform.common.yes')
                        : __('platform.common.no')),

            Sight::make('type', __('platform.requests.fields.type'))
                ->render(fn () => $this->requestMessage->type->label()),

            Sight::make('meta', __('platform.requests.fields.meta'))
                ->render(function () {
                    $meta = $this->requestMessage->meta ?? [];

                    $formatted = $this->requestMessage->type
                        ->formatMeta($meta);

                    $html = '<ul style="margin:0;padding-left:15px;">';

                    foreach ($formatted as $label => $value) {
                        $html .= "<li><strong>{$label}:</strong> {$value}</li>";
                    }

                    $html .= '</ul>';

                    return $html;
                }),

            Sight::make('created_at', __('platform.common.created_at')),

        ];
    }
}
