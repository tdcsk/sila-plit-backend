<?php

declare(strict_types=1);

namespace App\Domain\Order\Models;

use App\Domain\Region\Models\Region;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Where;
use Orchid\Filters\Types\WhereDateStartEnd;
use Orchid\Screen\AsSource;

final class Order extends Model
{
    use AsSource, Filterable;

    protected $table = 'orders';

    protected $fillable = [
        'name',
        'phone',
        'comment',
        'region_id',
        'total_amount',
        'has_on_request',
        'is_send_telegram',
        'is_send_email',
        'meta',
    ];

    protected $casts = [
        'total_amount'     => 'decimal:2',
        'has_on_request'   => 'boolean',
        'is_send_telegram' => 'boolean',
        'is_send_email'    => 'boolean',
        'meta'             => 'array',
    ];

    protected array $allowedFilters = [
        'id'         => Where::class,
        'name'       => Where::class,
        'phone'      => Where::class,
        'region_id'  => Where::class,
        'created_at' => WhereDateStartEnd::class,
    ];

    protected array $allowedSorts = [
        'id',
        'total_amount',
        'created_at',
        'is_send_telegram',
        'is_send_email',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
