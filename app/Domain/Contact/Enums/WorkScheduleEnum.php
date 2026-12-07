<?php

declare(strict_types=1);

namespace App\Domain\Contact\Enums;

enum WorkScheduleEnum: string
{
    case DAILY = 'daily';
    case WEEKDAYS = 'weekdays';
    case WEEKENDS = 'weekends';

    public function label(): string
    {
        return __('enums.contacts.schedule.' . $this->value);
    }
}
