<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use Orchid\Attachment\Models\Attachment;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Orchid\Filters\Types\Where;

final class Category extends Model
{
    use AsSource, Filterable, HasSlug;

    protected $table = 'categories';

    protected $fillable = [
        'h1',
        'slug',
        'seo_title',
        'seo_description',
        'helper_title',
        'helper_description',
        'helper_list',
        'is_active',
        'sort_order',
        'preview_attachment_id',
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

    public function subcategories()
    {
        return $this->hasMany(Subcategory::class);
    }

    public function activeSubcategories()
    {
        return $this->hasMany(Subcategory::class)
            ->active()
            ->sorted();
    }

    public function attachmentPreviewImage()
    {
        return $this->belongsTo(Attachment::class, 'preview_attachment_id');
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

    protected function previewImage(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->attachmentPreviewImage?->url()
        );
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('h1')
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
