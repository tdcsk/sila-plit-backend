<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Contacts;

use App\Domain\Contact\Models\ContactOffice;
use Illuminate\Support\Facades\DB;

final class UpdateContactOfficeAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(ContactOffice $office, array $data): ContactOffice
    {
        return DB::transaction(function () use ($office, $data): ContactOffice {

            $officeData = (array) ($data['office'] ?? []);

            $office->update([
                'name'      => (string) $officeData['name'],
                'address'   => (string) $officeData['address'],
                'latitude'  => $officeData['latitude'] ?? null,
                'longitude' => $officeData['longitude'] ?? null,
            ]);

            return $office->refresh();
        });
    }
}
