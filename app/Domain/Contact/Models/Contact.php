<?php

declare(strict_types=1);

namespace App\Domain\Contact\Models;

use App\Domain\Contact\Enums\WorkScheduleEnum;
use App\Domain\Region\Models\Region;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;

final class Contact extends Model
{
    use AsSource, Filterable;

    protected $table = 'contacts';

    protected $fillable = [
        'region_id',
        'phone',
        'email',
        'work_schedule',
    ];

    protected $casts = [
        'work_schedule' => WorkScheduleEnum::class,
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function offices(): HasMany
    {
        return $this->hasMany(ContactOffice::class);
    }
}
