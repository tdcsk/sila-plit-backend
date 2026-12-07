<?php

declare(strict_types=1);

namespace App\Domain\Social\Resources;

use App\Domain\Social\Models\SocialLink;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс социальной ссылки.
 *
 * Преобразует модель SocialLink в формат для публичного API,
 * включая базовые данные о названии, ссылке, иконке и статусе активности.
 *
 * @mixin SocialLink
 */
class SocialLinkResource extends JsonResource
{
    /**
     * Преобразование ресурса в массив для JSON-ответа.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'key'        => $this->key,
            'name'       => $this->name,
            'url'        => $this->url,
            'image'      => $this->image,
            'is_active'  => $this->is_active,
            'sort_order' => $this->sort_order,
        ];
    }
}
