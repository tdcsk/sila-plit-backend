<?php

declare(strict_types=1);

namespace Database\Seeders\Testing;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Models\PriceList;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductDimension;
use App\Domain\Catalog\Models\ProductGroup;
use App\Domain\Catalog\Models\Subcategory;
use App\Domain\Catalog\Models\Unit;
use App\Domain\Catalog\Enums\PriceListStatus;
use App\Domain\Catalog\Models\PriceListItem;
use App\Domain\Region\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class RelatedProductsTestSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Единица измерения
        $unitMm = Unit::firstOrCreate(
            ['slug' => 'mm'],
            [
                'title' => 'мм',
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        // 2. Регион + прайс-лист
        $region = Region::firstOrCreate(
            ['code' => 'msk'],
            [
                'name' => 'Москва',
                'slug' => 'moskva',
                'is_active' => true,
                'is_default' => true,
                'sort_order' => 0,
            ]
        );

        $priceList = PriceList::firstOrCreate(
            ['title' => 'Test Price List'],
            [
                'status' => PriceListStatus::ACTIVE,
                'processed_rows' => 0,
                'imported_items' => 0,
            ]
        );

        $region->update(['current_price_list_id' => $priceList->id]);

        // 3. Категория + подкатегория
        $category = Category::firstOrCreate(
            ['slug' => 'krovlia'],
            [
                'h1' => 'Кровля',
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        $subcategory = Subcategory::firstOrCreate(
            ['slug' => 'gibkaia-cerepica'],
            [
                'h1' => 'Гибкая черепица',
                'category_id' => $category->id,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        // 4. Группы
        $groupShinglas = ProductGroup::firstOrCreate(
            ['slug' => 'shinglas'],
            [
                'h1' => 'Шинглас',
                'subcategory_id' => $subcategory->id,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        $groupTechnonicol = ProductGroup::firstOrCreate(
            ['slug' => 'technonicol'],
            [
                'h1' => 'Технониколь',
                'subcategory_id' => $subcategory->id,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        // 5. Товары
        // Основа: Шинглас 1000×335, разные толщины
        $this->createProduct(
            h1: 'Шинглас 1000×335×3мм',
            sku: 'SHG-1000-335-3',
            length: 1000, width: 335, depth: 3,
            unit: $unitMm, subcategory: $subcategory, group: $groupShinglas,
            priceList: $priceList, price: 1000,
        );

        $target = $this->createProduct(
            h1: 'Шинглас 1000×335×5мм (ТЕСТОВЫЙ)',
            sku: 'SHG-1000-335-5',
            length: 1000, width: 335, depth: 5,
            unit: $unitMm, subcategory: $subcategory, group: $groupShinglas,
            priceList: $priceList, price: 1500,
        );

        $this->createProduct(
            h1: 'Шинглас 1000×335×8мм',
            sku: 'SHG-1000-335-8',
            length: 1000, width: 335, depth: 8,
            unit: $unitMm, subcategory: $subcategory, group: $groupShinglas,
            priceList: $priceList, price: 2000,
        );

        $this->createProduct(
            h1: 'Шинглас 1000×335×12мм',
            sku: 'SHG-1000-335-12',
            length: 1000, width: 335, depth: 12,
            unit: $unitMm, subcategory: $subcategory, group: $groupShinglas,
            priceList: $priceList, price: 2500,
        );

        // Для шага 2: другая группа, тот же размер, ТА ЖЕ толщина
        $this->createProduct(
            h1: 'Технониколь 1000×335×5мм',
            sku: 'TN-1000-335-5',
            length: 1000, width: 335, depth: 5,
            unit: $unitMm, subcategory: $subcategory, group: $groupTechnonicol,
            priceList: $priceList, price: 1400,
        );

        // Для шага 3: Шинглас, другой размер листа — добор по близости толщины
        $this->createProduct(
            h1: 'Шинглас 800×250×4мм',
            sku: 'SHG-800-250-4',
            length: 800, width: 250, depth: 4,
            unit: $unitMm, subcategory: $subcategory, group: $groupShinglas,
            priceList: $priceList, price: 1200,
        );

        $this->createProduct(
            h1: 'Шинглас 800×250×6мм',
            sku: 'SHG-800-250-6',
            length: 800, width: 250, depth: 6,
            unit: $unitMm, subcategory: $subcategory, group: $groupShinglas,
            priceList: $priceList, price: 1600,
        );

        $this->command?->info("Тестовый товар: {$target->slug}");
        $this->command?->info("Проверь: GET /v1/catalog/products/{$target->slug}");
    }

    private function createProduct(
        string $h1,
        string $sku,
        float $length,
        float $width,
        float $depth,
        Unit $unit,
        Subcategory $subcategory,
        ProductGroup $group,
        PriceList $priceList,
        float $price,
    ): Product {
        $slug = Str::slug($h1);

        /** @var Product $product */
        $product = Product::updateOrCreate(
            ['sku' => $sku],
            [
                'h1' => $h1,
                'slug' => $slug,
                'is_active' => true,
                'in_stock' => true,
                'sort_order' => 0,
                'sale_percent' => 0,
            ]
        );

        $product->subcategories()->sync([$subcategory->id]);
        $product->groups()->sync([$group->id]);

        ProductDimension::updateOrCreate(
            ['product_id' => $product->id],
            [
                'length_from' => $length,
                'length_unit_id' => $unit->id,
                'width_from' => $width,
                'width_unit_id' => $unit->id,
                'depth_from' => $depth,
                'depth_unit_id' => $unit->id,
            ]
        );

        // Цена
        PriceListItem::updateOrCreate(
            [
                'price_list_id' => $priceList->id,
                'product_id' => $product->id,
                'unit_id' => $unit->id,
            ],
            [
                'price' => $price,
                'is_on_request' => false,
            ]
        );

        return $product;
    }
}
