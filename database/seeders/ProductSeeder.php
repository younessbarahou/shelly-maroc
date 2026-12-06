<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class ProductSeeder extends Seeder
{
    /**
     * Seed the catalog from the JSON file produced by `catalog:import-shelly`.
     */
    public function run(): void
    {
        $path = base_path('database/data/shelly-catalog.json');

        if (! File::exists($path)) {
            throw new RuntimeException('Missing catalog data. Run `php artisan catalog:import-shelly` first.');
        }

        $products = json_decode((string) File::get($path), true);

        if (! is_array($products) || $products === []) {
            throw new RuntimeException('The catalog data file is not valid JSON or contains no products.');
        }

        $slugs = array_column($products, 'slug');

        if (count($slugs) !== count($products) || count($slugs) !== count(array_unique($slugs))) {
            throw new RuntimeException('The catalog data file contains missing or duplicate product handles.');
        }

        DB::transaction(function () use ($products): void {
            Product::query()->delete();

            $sortOrder = 0;

            foreach ($products as $data) {
                $product = Product::query()->updateOrCreate(
                    ['slug' => $data['slug']],
                    [
                        'category' => $data['category'],
                        'name' => $data['name'],
                        'sku' => $data['sku'] ?? null,
                        'price' => (int) $data['price'],
                        'available' => (bool) ($data['available'] ?? true),
                        'image' => $data['image'] ?? null,
                        'gallery' => $data['gallery'] ?? [],
                        'tags' => $data['tags'] ?? [],
                        'specs' => $data['specs'] ?? [],
                        'featured' => (bool) ($data['featured'] ?? false),
                        'is_active' => true,
                        'sort_order' => $sortOrder++,
                    ],
                );

                foreach ($data['translations'] ?? [] as $locale => $translation) {
                    $product->translations()->updateOrCreate(
                        ['locale' => $locale],
                        [
                            'tagline' => $translation['tagline'] ?? null,
                            'description' => $translation['description'] ?? null,
                            'meta_title' => $translation['meta_title'] ?? null,
                            'meta_description' => $translation['meta_description'] ?? null,
                        ],
                    );
                }
            }
        });

        $this->command?->info(sprintf('Seeded %d products from the Shelly catalog.', count($products)));
    }
}
