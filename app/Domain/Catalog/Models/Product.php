<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use App\Domain\Catalog\Enums\ProductMediaType;
use App\Domain\Catalog\Enums\ProductTagEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Sluggable\HasSlug;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Spatie\Sluggable\SlugOptions;
use Laravel\Scout\Searchable;
use Orchid\Filters\Types\Where;

final class Product extends Model
{
    use Searchable, AsSource, Filterable, HasSlug;

    protected $table = 'products';

    protected $fillable = [
        'h1',
        'slug',
        'sku',
        'seo_title',
        'seo_description',
        'description',
        'is_active',
        'sort_order',
        'sale_percent',
        'brand_id',
        'material_id',
        'in_stock',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'in_stock'     => 'boolean',
        'sort_order'   => 'integer',
        'sale_percent' => 'integer',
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
        'in_stock',
        'created_at',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('h1')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(120);
    }

    /** Медиа */
    public function media(): HasMany
    {
        return $this->hasMany(ProductMedia::class);
    }

    public function prices()
    {
        return $this->hasMany(PriceListItem::class);
    }

    /** Характеристики */
    public function meta(): HasMany
    {
        return $this->hasMany(ProductMeta::class);
    }

    public function subcategories(): BelongsToMany
    {
        return $this->belongsToMany(
            Subcategory::class,
            'product_subcategory'
        )->withTimestamps();
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductGroup::class,
            'product_group_product'
        )
        ->withPivot('sort_order')
        ->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function shortMeta(): HasMany
    {
        return $this->meta()->where('is_full', false);
    }

    public function fullMeta(): HasMany
    {
        return $this->meta()->where('is_full', true);
    }

    public function dimensions(): HasOne
    {
        return $this->hasOne(ProductDimension::class);
    }

    public function relatedProducts(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_related',
            'product_id',
            'related_product_id',
        )
        ->withPivot(['position', 'source'])
        ->orderBy('product_related.position')
        ->orderBy('product_related.id');
    }

    public function relatedLinks()
    {
        return $this->hasMany(ProductRelated::class, 'product_id')
            ->orderBy('position')
            ->orderBy('id');
    }

    public function scopeInStock($query)
    {
        return $query->where('in_stock', true);
    }

    public function scopeBySubcategory($query, int $subcategoryId)
    {
        return $query
            ->where('is_active', true)
            ->whereHas('subcategories', function ($q) use ($subcategoryId) {
                $q->where('subcategories.id', $subcategoryId);
            });
    }

    public function scopeWithTag($query, ProductTagEnum $tag)
    {
        return $query->whereHas('tags', fn ($q) =>
            $q->where('slug', $tag->value)
        );
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }

    public function previewMedia(): ?ProductMedia
    {
        return $this->media()
            ->where('type', ProductMediaType::PREVIEW)
            ->first();
    }

    public function mainMedia(): ?ProductMedia
    {
        return $this->media()
            ->where('is_main', true)
            ->first();
    }

    public function scopeNotPopular($query)
    {
        return $query->active()->whereDoesntHave('tags', fn ($q) =>
            $q->where('slug', ProductTagEnum::POPULAR->value)
        );
    }

    public function scopeWithDiscount($query)
    {
        return $query->active()->where('sale_percent', '>', 0);
    }

    public function scopeNotSaleTagged($query)
    {
        return $query->withDiscount()->whereDoesntHave('tags', fn ($q) =>
            $q->where('slug', ProductTagEnum::SALE->value)
        );
    }

    public function searchableAs(): string
    {
        return 'products';
    }

    public function toSearchableArray(): array
    {
        $this->loadMissing([
            'subcategories' => fn ($q) =>
                $q->with('category'),
        ]);

        $activeSubcategories = $this->subcategories
            ->where('is_active', true);

        $activeCategoryIds = $activeSubcategories
            ->filter(fn ($subcategory) =>
                $subcategory->category?->is_active === true
            )
            ->pluck('category_id')
            ->unique()
            ->values()
            ->all();

        return [
            'id' => (int) $this->id,
            'h1' => (string) $this->h1,
            'is_active' => (bool) $this->is_active,
            'has_active_subcategory' =>
                $activeSubcategories->isNotEmpty(),
            'subcategory_ids' =>
                $activeSubcategories
                    ->pluck('id')
                    ->values()
                    ->all(),
            'category_ids' => $activeCategoryIds,
        ];
    }
}
