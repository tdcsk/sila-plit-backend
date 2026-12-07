<?php

declare(strict_types=1);

namespace App\Admin\Domain;

use App\Admin\Domain\Access\UserAccess;
use App\Admin\Domain\Presenters\UserPresenter;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;

/**
 * Модель администратора панели управления.
 *
 * Используется ТОЛЬКО для админки (Orchid),
 * не связана с публичной аутентификацией пользователей.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property bool $is_active
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method bool hasAccess(string $permission)
 * @method bool hasAnyAccess(array $permissions)
 *
 * @mixin \Eloquent
 */
final class Admin extends Authenticatable
{
    use AsSource, Notifiable, UserAccess, Filterable;

    /**
     * Таблица администраторов.
     *
     * @var string
     */
    protected $table = 'admins';

    /**
     * Массово заполняемые поля.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'permissions',
        'is_active',
    ];

    /**
     * Скрытые поля.
     *
     * @var array<int,string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Касты атрибутов.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'permissions' => 'array',
    ];

    protected array $allowedFilters = [
        'name' => Like::class,
        'email' => Like::class,
    ];

    protected array $allowedSorts = [
        'id',
        'is_active',
    ];

    /**
     * Presenter для Orchid.
     *
     * Используется для:
     * - отображения имени
     * - аватара
     * - информации в шапке админки
     *
     * @return UserPresenter
     */
    public function presenter(): UserPresenter
    {
        return new UserPresenter($this);
    }
}
