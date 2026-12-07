<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;

final class PriceListItem extends Model
{
    use AsSource, Filterable;

    protected $fillable = [
        'price_list_id',
        'product_id',
        'unit_id',
        'price',
        'is_on_request',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_on_request' => 'boolean',
    ];

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(PriceList::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
