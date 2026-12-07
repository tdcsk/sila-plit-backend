<?php

declare(strict_types=1);

namespace App\Domain\Contact\Repositories;

use App\Domain\Contact\Models\Contact;

final class ContactRepository
{
    /**
     * Получить контакт по региону.
     */
    public function findByRegionId(int $regionId): ?Contact
    {
        return Contact::query()
            ->with('offices')
            ->where('region_id', $regionId)
            ->first();
    }
}
