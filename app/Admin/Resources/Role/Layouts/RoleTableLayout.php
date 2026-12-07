<?php

declare(strict_types=1);

namespace App\Admin\Resources\Role\Layouts;

use App\Admin\Domain\Role;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

/**
 * Таблица ролей.
 */
final class RoleTableLayout extends Table
{
    protected $target = 'roles';

    /**
     * @return iterable<int,TD>
     */
    protected function columns(): iterable
    {
        return [
            TD::make('id', '#')->sort(),
            TD::make('name', __('platform.roles.fields.name')),
            TD::make('slug', __('platform.roles.fields.slug')),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_RIGHT)
                ->render(static function (Role $role): DropDown {
                    return DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('platform.common.edit'))
                                ->route('platform.roles.edit', $role->id)
                                ->icon('bs.pencil'),
                        ]);
                }),
        ];
    }
}
