<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use App\Domain\Catalog\Enums\ProductMediaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Orchid\Attachment\Models\Attachment;

final class ProductMedia extends Model
{
    protected $table = 'product_media';

    protected $fillable = [
        'product_id',
        'attachment_id',
        'type',
        'is_main',
        'sort_order',
    ];

    protected $casts = [
        'type'       => ProductMediaType::class,
        'is_main'    => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attachment(): BelongsTo
    {
        return $this->belongsTo(Attachment::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->attachment?->url()
        );
    }

    public function scopeMain($query)
    {
        return $query->where('is_main', true);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }
}
