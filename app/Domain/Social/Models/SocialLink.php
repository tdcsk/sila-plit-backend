<?php

declare(strict_types=1);

namespace App\Domain\Social\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Models\Attachment;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;

/**
 * @property int         $id
 * @property string      $key
 * @property string      $name
 * @property string      $url
 * @property int|null    $attachment_id
 * @property bool        $is_active
 * @property int         $sort_order
 *
 * @property-read string|null     $image
 * @property-read Attachment|null $attachment
 */
class SocialLink extends Model
{
    use AsSource, Filterable;

    protected $table = 'social_links';

    protected $fillable = [
        'key',
        'name',
        'url',
        'attachment_id',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    protected array $allowedFilters = [
        'name' => Like::class,
        'key' => Like::class,
        'url' => Like::class,
    ];

    /**
     * The attributes for which can use sort in url.
     *
     * @var array
     */
    protected $allowedSorts = [
        'id',
        'is_active',
        'sort_order',
        'updated_at',
        'created_at',
    ];

    public function attachment(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'attachment_id');
    }

    protected function image(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->attachment?->url()
        );
    }
}
