<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Region;

use App\Domain\Region\Models\Region;
use Illuminate\Support\Facades\DB;

final class UpdateRegionAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(Region $region, array $data): Region
    {
        return DB::transaction(function () use ($region, $data): Region {
            $regionData = (array) ($data['region'] ?? []);

            $isDefault = (bool) ($regionData['is_default'] ?? false);

            if ($isDefault) {
                Region::query()
                    ->where('id', '!=', $region->id)
                    ->update(['is_default' => false]);
            }

            $region->update([
                'slug'       => $regionData['slug'] ?? $region->slug,
                'code'       => $regionData['code'] ?? $region->code,
                'name'       => (string) $regionData['name'],
                'sort_order' => $regionData['sort_order'] ?? null,
                'is_active'  => (bool) ($regionData['is_active'] ?? false),
                'is_default' => $isDefault,
                'hero_title'       => $regionData['hero_title'] ?? null,
                'hero_description' => $regionData['hero_description'] ?? null,
                'legal_name'       => $regionData['legal_name'] ?? null,
                'legal_from_year'  => $regionData['legal_from_year'] ?? null,
                'legal_to_year'    => $regionData['legal_to_year'] ?? null,
                'helper_title'       => $regionData['helper_title'] ?? null,
                'helper_description' => $regionData['helper_description'] ?? null,
                'legal_inn'      => $regionData['legal_inn'] ?? null,
                'legal_ogrn'     => $regionData['legal_ogrn'] ?? null,
                'legal_address'  => $regionData['legal_address'] ?? null,
                'helper_list'    => $regionData['helper_list'] ?? [],
                'current_price_list_id' => $regionData['current_price_list_id'] ?? null,
            ]);

            return $region->refresh();
        });
    }
}
