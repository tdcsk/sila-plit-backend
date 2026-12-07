<?php

declare(strict_types=1);

namespace App\Domain\Contact\Services;

use App\Domain\Contact\Models\Contact;
use App\Domain\Contact\Repositories\ContactRepository;
use RuntimeException;

final class ContactService
{
    public function __construct(
        private readonly ContactRepository $repository,
    ) {}

    /**
     * Получить контакт текущего региона.
     */
    public function getCurrentRegionContact(): Contact
    {
        $region = app()->bound('currentRegion') ? app('currentRegion') : null;

        if (!$region) {
            throw new RuntimeException(
                __('services.contacts.errors.region_not_defined')
            );
        }

        $contact = $this->repository->findByRegionId($region->id);

        if (!$contact) {
            throw new RuntimeException(
                __('services.contacts.errors.not_found')
            );
        }

        return $contact;
    }
}
