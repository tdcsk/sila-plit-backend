<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Contacts;

use App\Domain\Contact\Models\Contact;
use App\Domain\Contact\Models\ContactOffice;
use Illuminate\Support\Facades\DB;

final class CreateContactOfficeAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(Contact $contact, array $data): ContactOffice
    {
        return DB::transaction(function () use ($contact, $data): ContactOffice {

            $officeData = (array) ($data['office'] ?? []);

            return $contact->offices()->create([
                'name'      => (string) $officeData['name'],
                'address'   => (string) $officeData['address'],
                'latitude'  => $officeData['latitude'] ?? null,
                'longitude' => $officeData['longitude'] ?? null,
            ]);
        });
    }
}
