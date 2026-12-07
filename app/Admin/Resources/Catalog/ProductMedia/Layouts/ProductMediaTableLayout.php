<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductMedia\Layouts;

use App\Domain\Catalog\Enums\ProductMediaType;
use App\Domain\Catalog\Models\ProductMedia;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;

/**
 * Таблица медиа товара.
 */
final class ProductMediaTableLayout extends Table
{
    protected $target = 'media';

    protected function columns(): iterable
    {
        return [
            TD::make('preview')
                ->render(static function (ProductMedia $media): string {
                    if (!$media->attachment) {
                        return '—';
                    }

                    return sprintf(
                        "<img src='%s' width='64' loading='lazy'>",
                        e($media->attachment->url())
                    );
                }),
            TD::make('type', __('platform.catalog.product_media.fields.type'))
                ->render(static function (ProductMedia $media): string {
                    /** @var ProductMediaType $type */
                    $type = $media->type;

                    return $type->title();
                }),
            TD::make('is_main', __('platform.catalog.product_media.fields.is_main'))
                ->render(static function (ProductMedia $media): string {
                    return $media->is_main
                        ? __('platform.common.yes')
                        : '—';
                }),
            TD::make('is_preview', __('platform.catalog.product_media.fields.is_preview'))
                ->render(static function (ProductMedia $media): string {
                    return $media->type === ProductMediaType::PREVIEW
                        ? __('platform.common.yes')
                        : '—';
                }),
            TD::make('sort_order', __('platform.catalog.product_media.fields.sort_order'))
                ->align(TD::ALIGN_CENTER)
                ->render(static fn (ProductMedia $media): string =>
                    (string) $media->sort_order
                ),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_RIGHT)
                ->render(static function (ProductMedia $media): DropDown {
                    return DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Button::make(__('platform.catalog.product_media.actions.set_main'))
                                ->icon('bs.star')
                                ->method('setMain', [
                                    'media' => $media->id,
                                ])
                                ->canSee(
                                    ! $media->is_main
                                    && $media->type !== ProductMediaType::VIDEO
                                ),
                            Button::make(__('platform.catalog.product_media.actions.set_preview'))
                                ->icon('bs.eye')
                                ->method('setPreview', [
                                    'media' => $media->id,
                                ])
                                ->canSee(
                                    $media->type !== ProductMediaType::PREVIEW
                                    && $media->type !== ProductMediaType::VIDEO
                                ),
                            Button::make(__('platform.common.delete'))
                                ->icon('bs.trash')
                                ->confirm(
                                    __('platform.catalog.product_media.confirm.delete')
                                )
                                ->method('delete', [
                                    'media' => $media->id,
                                ]),
                            ModalToggle::make(__('platform.catalog.product_media.actions.change_order'))
                                ->icon('bs.sort-numeric-down')
                                ->modal('editSortModal')
                                ->method('updateSort')
                                ->asyncParameters([
                                    'media' => $media->id,
                                ]),
                        ]);
                }),
        ];
    }
}
