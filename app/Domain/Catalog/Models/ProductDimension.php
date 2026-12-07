<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ProductDimension extends Model
{
    protected $table = 'product_dimensions';

    protected $fillable = [
        'product_id',
        'length_from',
        'length_to',
        'length_unit_id',
        'width_from',
        'width_to',
        'width_unit_id',
        'depth_from',
        'depth_to',
        'depth_unit_id',
    ];

    protected $casts = [
        'length_from' => 'decimal:3',
        'length_to'   => 'decimal:3',
        'width_from'  => 'decimal:3',
        'width_to'    => 'decimal:3',
        'depth_from'  => 'decimal:3',
        'depth_to'    => 'decimal:3',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function lengthUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'length_unit_id');
    }

    public function widthUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'width_unit_id');
    }

    public function depthUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'depth_unit_id');
    }
}
