<?php

declare(strict_types=1);

namespace App\Domain\Request\Models;

use App\Domain\Request\Enums\RequestTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Where;
use Orchid\Filters\Types\WhereDateStartEnd;

final class RequestMessage extends Model
{
    use AsSource, Filterable;

    protected $table = 'requests';

    protected $fillable = [
        'name',
        'phone',
        'type',
        'meta',
        'is_send_telegram',
        'is_send_email',
    ];

    protected $casts = [
        'meta' => 'array',
        'type' => RequestTypeEnum::class,
        'is_send_telegram' => 'boolean',
        'is_send_email' => 'boolean',
    ];

    protected array $allowedFilters = [
        'id' => Where::class,
        'name' => Where::class,
        'phone' => Where::class,
        'type' => Where::class,
        'created_at' => WhereDateStartEnd::class,
    ];

    protected array $allowedSorts = [
        'id',
        'is_send_telegram',
        'is_send_email',
    ];
}
