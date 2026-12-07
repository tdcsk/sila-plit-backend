<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Orchid\Filters\Types\Where;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property int $sort_order
 */
final class Brand extends Model
{
    use AsSource, Filterable, HasSlug;

    protected $table = 'brands';

    protected $fillable = [
        'title',
        'slug',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected array $allowedFilters = [
        'id' => Where::class,
        'title' => Where::class,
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

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(100);
    }

    /**
     * Принудительно перегенерировать slug
     */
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
