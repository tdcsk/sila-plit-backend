<?php

declare(strict_types=1);

namespace App\Admin\Resources\Admin\Layouts;

use App\Admin\Domain\Admin;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

/**
 * Таблица администраторов.
 */
final class AdminTableLayout extends Table
{
    protected $target = 'admins';

    /**
     * @return iterable<int,TD>
     */
    protected function columns(): iterable
    {
        return [
            TD::make('id', '#')->sort(),

            TD::make('name', __('platform.admins.fields.name'))
                ->filter(TD::FILTER_TEXT),

            TD::make('email', __('platform.admins.fields.email'))
                ->filter(TD::FILTER_TEXT),

            TD::make('is_active', __('platform.admins.fields.is_active'))
                ->render(static fn (Admin $admin): string =>
                    $admin->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),

            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_RIGHT)
                ->render(static function (Admin $admin): DropDown|string {
                    /** @var Admin|null $currentAdmin */
                    $currentAdmin = auth('admin')->user();

                    if (!$currentAdmin) {
                        return '';
                    }

                    $canEdit = $currentAdmin->hasAccess('platform.admins.edit');
                    $isSelf  = $currentAdmin->id === $admin->id;

                    return DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('platform.common.edit'))
                                ->icon('bs.pencil')
                                ->route('platform.admins.edit', $admin->id)
                                ->canSee($canEdit),
                            Button::make(__('platform.common.delete'))
                                ->icon('bs.trash')
                                ->confirm(__('platform.admins.confirm.delete'))
                                ->method('remove', [
                                    'adminId' => $admin->id,
                                ])
                                ->canSee($canEdit && !$isSelf),
                        ]);
                }),
        ];
    }
}
