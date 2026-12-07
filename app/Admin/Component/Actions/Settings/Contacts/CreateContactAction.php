<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Contacts;

use App\Domain\Contact\Models\Contact;
use Illuminate\Support\Facades\DB;

final class CreateContactAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(array $data): Contact
    {
        return DB::transaction(function () use ($data): Contact {

            $contactData = (array) ($data['contact'] ?? []);

            return Contact::query()->create([
                'region_id'     => (int) $contactData['region_id'],
                'phone'         => (string) $contactData['phone'],
                'email'         => (string) $contactData['email'],
                'work_schedule' => $contactData['work_schedule'],
            ]);
        });
    }
}
