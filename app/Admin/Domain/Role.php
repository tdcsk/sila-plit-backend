<?php

declare(strict_types=1);

namespace App\Admin\Domain;

use App\Admin\Domain\Access\StatusAccess;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;

final class Role extends Model
{
    use AsSource, StatusAccess, Filterable;

    protected $fillable = [
        'slug',
        'name',
        'permissions',
    ];

    protected array $allowedFilters = [
        'name' => Like::class,
        'slug' => Like::class,
    ];

    protected array $allowedSorts = [
        'id',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    public function admins()
    {
        return $this->belongsToMany(
            Admin::class,
            'admin_role'
        );
    }
}
