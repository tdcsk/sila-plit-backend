<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Models;

use App\Domain\Catalog\Enums\PriceListStatus;
use App\Domain\Region\Models\Region;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Where;
use Orchid\Filters\Types\WhereDateStartEnd;

final class PriceList extends Model
{
    use AsSource, Filterable;

    protected $fillable = [
        'title',
        'file_path',
        'checksum',
        'status',
        'processed_rows',
        'imported_items',
        'error_message',
        'import_started_at',
        'import_finished_at',
    ];

    protected $casts = [
        'status' => PriceListStatus::class,
        'processed_rows' => 'integer',
        'imported_items' => 'integer',
        'import_started_at' => 'datetime',
        'import_finished_at' => 'datetime',
    ];

    protected array $allowedFilters = [
        'id' => Where::class,
        'title' => Where::class,
        'status' => Where::class,
        'created_at' => WhereDateStartEnd::class,
    ];

    protected array $allowedSorts = [
        'id',
        'created_at',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PriceListItem::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function regions()
    {
        return $this->hasMany(
            Region::class,
            'current_price_list_id'
        );
    }

    public function markProcessing(): void
    {
        $this->update([
            'status' => PriceListStatus::PROCESSING,
            'import_started_at' => now(),
            'error_message' => null,
        ]);
    }

    public function markActive(): void
    {
        $this->update([
            'status' => PriceListStatus::ACTIVE,
            'import_finished_at' => now(),
        ]);
    }

    public function markFailed(string $message): void
    {
        $this->update([
            'status' => PriceListStatus::FAILED,
            'error_message' => $message,
            'import_finished_at' => now(),
        ]);
    }
}
