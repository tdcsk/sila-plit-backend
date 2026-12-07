<?php

declare(strict_types=1);

namespace App\Domain\Contact\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;

final class ContactOffice extends Model
{
    use AsSource, Filterable;

    protected $table = 'contact_offices';

    protected $fillable = [
        'contact_id',
        'name',
        'address',
        'latitude',
        'longitude',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
}
