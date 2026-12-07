<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Models\Subcategory;
use App\Domain\Catalog\Models\ProductGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class CatalogImportSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/files/import/import_old_db.csv');

        $dryRun = false;

        $tree = $this->readCsv($path);

        $stats = [
            'categories' => 0,
            'subcategories' => 0,
            'groups' => 0,
        ];

        $import = function () use ($tree, $dryRun, &$stats) {
            $catSort = 0;

            foreach ($tree as $catNode) {
                $catSort++;

                $category = Category::query()
                    ->where('h1', $catNode['name'])
                    ->first();

                if (!$category) {
                    $stats['categories']++;

                    if (!$dryRun) {
                        $category = Category::create([
                            'h1' => $catNode['name'],
                            'is_active' => $catNode['status'] === 'показываем',
                            'sort_order' => $catSort,
                        ]);
                        $category->regenerateSlug();
                    }
                }

                if (!$category && $dryRun) {
                    continue;
                }
                $subSort = 0;

                foreach ($catNode['subcategories'] as $subNode) {
                    $subSort++;

                    $subcategory = Subcategory::query()
                        ->where('category_id', $category->id ?? 0)
                        ->where('h1', $subNode['name'])
                        ->first();

                    if (!$subcategory) {
                        $stats['subcategories']++;

                        if (!$dryRun) {
                            $subcategory = Subcategory::create([
                                'category_id' => $category->id,
                                'h1' => $subNode['name'],
                                'is_active' => $subNode['status'] === 'показываем',
                                'sort_order' => $subSort,
                            ]);
                            $subcategory->regenerateSlug();
                        }
                    }

                    if (!$subcategory && $dryRun) {
                        continue;
                    }
                    $groupSort = 0;

                    foreach ($subNode['groups'] as $groupTitle) {
                        $groupSort++;

                        $exists = ProductGroup::query()
                            ->where('subcategory_id', $subcategory->id ?? 0)
                            ->where('h1', $groupTitle)
                            ->exists();

                        if (!$exists) {
                            $stats['groups']++;

                            if (!$dryRun) {
                                $group = ProductGroup::create([
                                    'subcategory_id' => $subcategory->id,
                                    'h1' => $groupTitle,
                                    'is_active' => $subNode['status'] === 'показываем',
                                    'sort_order' => $groupSort,
                                ]);
                                $group->regenerateSlug();
                            }
                        }
                    }
                }
            }
        };

        $dryRun ? $import() : DB::transaction($import);

        dump([
            'dry_run' => $dryRun,
            'stats' => $stats,
        ]);
    }

    private function readCsv(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException("CSV not found: {$path}");
        }

        $handle = fopen($path, 'r');
        $delimiter = $this->detectDelimiter($handle);
        rewind($handle);

        $tree = [];
        $currentCategory = null;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $row = array_map(fn ($v) => trim((string) $v), $row);

            if ($this->isEmpty($row)) {
                continue;
            }

            $status = mb_strtolower($row[0] ?? '');
            $nameRaw = $row[1] ?? '';

            if (!$status || !$nameRaw) {
                continue;
            }

            $groups = array_values(array_filter(array_slice($row, 2)));

            if (str_starts_with($nameRaw, 'CAT:')) {
                $name = trim(substr($nameRaw, 4));

                $tree[] = [
                    'status' => $status,
                    'name' => $name,
                    'subcategories' => [],
                ];

                $currentCategory = &$tree[array_key_last($tree)];
                continue;
            }

            if (str_starts_with($nameRaw, 'SUB:')) {
                if (!$currentCategory) {
                    throw new \RuntimeException("SUB without CAT: {$nameRaw}");
                }

                $name = trim(substr($nameRaw, 4));

                $currentCategory['subcategories'][] = [
                    'status' => $status,
                    'name' => $name,
                    'groups' => $groups,
                ];
            }
        }

        fclose($handle);

        return $tree;
    }

    private function detectDelimiter($handle): string
    {
        $sample = fgets($handle) ?: '';
        rewind($handle);

        foreach ([';', ',', "\t"] as $d) {
            if (str_contains($sample, $d)) {
                return $d;
            }
        }

        return ';';
    }

    private function isEmpty(array $row): bool
    {
        foreach ($row as $v) {
            if ($v !== '') {
                return false;
            }
        }
        return true;
    }
}
