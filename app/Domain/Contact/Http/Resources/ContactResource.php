<?php

declare(strict_types=1);

namespace App\Domain\Contact\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Contact\Models\Contact
 */
final class ContactResource extends JsonResource
{
    /**
     * @return array<string,mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'phone' => $this->phone,
            'email' => $this->email,

            'work_schedule' => [
                'value' => $this->work_schedule->value,
                'label' => $this->work_schedule->label(),
            ],

            'offices' => OfficeResource::collection(
                $this->whenLoaded('offices')
            ),
        ];
    }
}
