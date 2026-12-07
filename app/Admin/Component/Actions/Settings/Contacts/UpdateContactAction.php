<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Contacts;

use App\Domain\Contact\Models\Contact;
use Illuminate\Support\Facades\DB;

final class UpdateContactAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(Contact $contact, array $data): Contact
    {
        return DB::transaction(function () use ($contact, $data): Contact {

            $contactData = (array) ($data['contact'] ?? []);

            $contact->update([
                'region_id'     => (int) $contactData['region_id'],
                'phone'         => (string) $contactData['phone'],
                'email'         => (string) $contactData['email'],
                'work_schedule' => $contactData['work_schedule'],
            ]);

            return $contact->refresh();
        });
    }
}
