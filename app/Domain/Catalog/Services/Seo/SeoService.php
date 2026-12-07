<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Seo;

use App\Domain\Catalog\Http\Resources\Brand\BrandResource;
use App\Domain\Catalog\Http\Resources\Material\MaterialResource;
use App\Domain\Catalog\Models\Brand;
use App\Domain\Catalog\Models\Material;
use App\Domain\Catalog\Repositories\CategoryRepository;
use App\Domain\Catalog\Repositories\SubcategoryRepository;
use App\Domain\Catalog\Repositories\ProductGroupRepository;
use App\Domain\Catalog\Repositories\ProductRepository;
use Illuminate\Support\Collection;

final class SeoService
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly SubcategoryRepository $subcategories,
        private readonly ProductGroupRepository $groups,
        private readonly ProductRepository $products,
    ) {}

    /**
     * Получить карту сайта каталога.
     *
     * @return array<string,array<int,string>>
     */
    public function getCatalogMap(): array
    {
        return [
            'categories'      => $this->categories->getAllSlug(),
            'subcategories'   => $this->subcategories->getAllFullSlug(),
            'product_groups'  => $this->groups->getAllFullSlug(),
            'products'        => $this->products->getAllSlug(),
        ];
    }

    public function encodeFilters(
        ?array $brandSlugs = null,
        ?array $materialSlugs = null,
        ?int $priceMin = null,
        ?int $priceMax = null,
        ?int $lengthMin = null,
        ?int $lengthMax = null,
        ?int $widthMin = null,
        ?int $widthMax = null,
        ?int $depthMin = null,
        ?int $depthMax = null,
    ): ?string {
        $parts = [];

        $brandSlugs = array_values(array_filter($brandSlugs ?? []));
        $materialSlugs = array_values(array_filter($materialSlugs ?? []));

        if ($brandSlugs) {
            sort($brandSlugs);
            $parts[] = 'brands-is-' . implode('-or-', $brandSlugs);
        }

        if ($materialSlugs) {
            sort($materialSlugs);
            $parts[] = 'materials-is-' . implode('-or-', $materialSlugs);
        }

        if ($rangePart = $this->encodeRange('price', $priceMin, $priceMax)) {
            $parts[] = $rangePart;
        }

        if ($rangePart = $this->encodeRange('length', $lengthMin, $lengthMax)) {
            $parts[] = $rangePart;
        }

        if ($rangePart = $this->encodeRange('width', $widthMin, $widthMax)) {
            $parts[] = $rangePart;
        }

        if ($rangePart = $this->encodeRange('depth', $depthMin, $depthMax)) {
            $parts[] = $rangePart;
        }

        return $parts ? implode('-and-', $parts) : null;
    }

    private function encodeRange(string $prefix, ?int $min, ?int $max): ?string
    {
        if ($min === null && $max === null) {
            return null;
        }

        if ($min !== null && $max !== null) {
            return "{$prefix}-from-{$min}-to-{$max}";
        }

        if ($min !== null) {
            return "{$prefix}-from-{$min}";
        }

        return "{$prefix}-to-{$max}";
    }

    /**
     * @return array{
     *     brands: Collection<int,Brand>,
     *     materials: Collection<int,Material>,
     *     price: array{min: ?int, max: ?int},
     *     length: array{min: ?int, max: ?int},
     *     width:  array{min: ?int, max: ?int},
     *     depth:  array{min: ?int, max: ?int}
     * }
     */
    public function decodeFilters(string $slug): array
    {
        $result = [
            'brands' => collect(),
            'materials' => collect(),
            'price'  => ['min' => null, 'max' => null],
            'length' => ['min' => null, 'max' => null],
            'width'  => ['min' => null, 'max' => null],
            'depth'  => ['min' => null, 'max' => null],
        ];

        $blocks = explode('-and-', $slug);

        foreach ($blocks as $block) {
            if (str_starts_with($block, 'brands-is-')) {
                $value = substr($block, strlen('brands-is-'));
                $slugs = array_values(array_filter(explode('-or-', $value)));

                $result['brands'] = Brand::query()
                    ->active()
                    ->whereIn('slug', $slugs)
                    ->get();

                continue;
            }

            if (str_starts_with($block, 'materials-is-')) {
                $value = substr($block, strlen('materials-is-'));
                $slugs = array_values(array_filter(explode('-or-', $value)));

                $result['materials'] = Material::query()
                    ->active()
                    ->whereIn('slug', $slugs)
                    ->get();

                continue;
            }

            foreach (['price', 'length', 'width', 'depth'] as $prefix) {
                if ($this->decodeRange($block, $prefix, $result[$prefix])) {
                    continue 2;
                }
            }
        }

        return [
            'brands'    => BrandResource::collection($result['brands']),
            'materials' => MaterialResource::collection($result['materials']),
            'price'     => $result['price'],
            'length'    => $result['length'],
            'width'     => $result['width'],
            'depth'     => $result['depth'],
        ];
    }

    /**
     * Пытается распарсить блок как диапазон с указанным префиксом.
     * Мутирует $target по ссылке, возвращает true при успешном парсинге.
     *
     * @param array{min: ?int, max: ?int} $target
     */
    private function decodeRange(string $block, string $prefix, array &$target): bool
    {
        if (preg_match("/^{$prefix}-from-(\d+)-to-(\d+)$/", $block, $m)) {
            $target['min'] = (int) $m[1];
            $target['max'] = (int) $m[2];
            return true;
        }

        if (preg_match("/^{$prefix}-from-(\d+)$/", $block, $m)) {
            $target['min'] = (int) $m[1];
            return true;
        }

        if (preg_match("/^{$prefix}-to-(\d+)$/", $block, $m)) {
            $target['max'] = (int) $m[1];
            return true;
        }

        return false;
    }
}
