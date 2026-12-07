<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Orchid\Filters\Types\Where;

final class ProductGroup extends Model
{
    use AsSource, Filterable, HasSlug;

    protected $table = 'product_groups';

    protected $fillable = [
        'subcategory_id',
        'h1',
        'slug',
        'is_active',
        'sort_order',
        'helper_title',
        'helper_description',
        'helper_list',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected array $allowedFilters = [
        'id' => Where::class,
        'h1' => Where::class,
        'slug' => Where::class,
    ];

    protected array $allowedSorts = [
        'id',
        'sort_order',
        'is_active',
        'created_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (empty($model->slug)) {
                $model->slug = 'tmp-' . Str::uuid();
            }
        });
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_group_product'
        )
        ->withPivot('sort_order')
        ->withTimestamps()
        ->orderByPivot('sort_order');
    }

    protected function helperList(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value
                ? json_decode($value, true)
                : [],
            set: fn ($value) => $value
                ? json_encode(array_values($value))
                : null,
        );
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('h1')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(120);
    }

    public function regenerateSlug(): void
    {
        $this->slug = '';

        $this->generateSlug();
        $this->saveQuietly();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }
}
