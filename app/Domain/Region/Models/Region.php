<?php

declare(strict_types=1);

namespace App\Domain\Region\Models;

use App\Domain\Catalog\Models\PriceList;
use App\Domain\Contact\Models\Contact;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * Region — регион проекта.
 *
 * @property int $id
 * @property string $slug
 * @property string $code
 * @property string $name
 * @property bool $is_active
 * @property bool $is_default
 */
class Region extends Model
{
    use AsSource, Filterable, HasSlug;

    protected $table = 'regions';

    protected $fillable = [
        'slug',
        'code',
        'name',
        'is_active',
        'is_default',
        'sort_order',
        'hero_title',
        'hero_description',
        'legal_name',
        'legal_inn',
        'legal_ogrn',
        'legal_address',
        'legal_from_year',
        'legal_to_year',
        'helper_title',
        'helper_description',
        'helper_list',
        'current_price_list_id',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'is_default' => 'boolean',
    ];

    /**
     * Временный slug при создании,
     * если по каким-то причинам генерация не сработала.
     */
    protected static function booted(): void
    {
        static::creating(function (Region $region): void {
            if (empty($region->slug)) {
                $region->slug = 'tmp-' . Str::uuid()->toString();
            }
        });
    }

    public function contact(): HasOne
    {
        return $this->hasOne(Contact::class);
    }

    public function currentPriceList()
    {
        return $this->belongsTo(
            PriceList::class,
            'current_price_list_id'
        );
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

    /**
     * Источник slug — name региона.
     */
    protected function slugSource(): string
    {
        $title = $this->name;

        if (is_string($title) && trim($title) !== '') {
            return $title;
        }

        return 'tmp-' . Str::uuid()->toString();
    }

    /**
     * Настройки генерации slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(fn () => $this->slugSource())
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(100)
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * Принудительно перегенерировать slug.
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

    public function getLegalPeriodAttribute(): ?string
    {
        $currentYear = now()->year;

        if (!$this->legal_from_year) {
            return (string) $currentYear;
        }

        if ($this->legal_to_year) {
            return "{$this->legal_from_year}–{$this->legal_to_year}";
        }

        return "{$this->legal_from_year}–{$currentYear}";
    }
}
