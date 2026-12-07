<?php

declare(strict_types=1);

namespace App\Domain\Order\Models;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

final class OrderItem extends Model
{
    use AsSource, Filterable;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'unit_id',
        'product_h1',
        'product_sku',
        'unit_name',
        'unit_price',
        'quantity',
        'subtotal',
        'is_on_request',
    ];

    protected $casts = [
        'unit_price'    => 'decimal:2',
        'subtotal'      => 'decimal:2',
        'quantity'      => 'integer',
        'is_on_request' => 'boolean',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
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
