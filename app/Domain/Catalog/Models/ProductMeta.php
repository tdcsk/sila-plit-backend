<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

final class ProductMeta extends Model
{
    use AsSource, Filterable;

    protected $table = 'product_meta';

    protected $fillable = [
        'product_id',
        'key',
        'value',
        'is_full',
        'sort_order',
    ];

    protected $casts = [
        'is_full'    => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeFull($query)
    {
        return $query->where('is_full', true);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }
}
