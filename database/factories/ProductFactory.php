<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Shelly '.fake()->unique()->bothify('Test ##??');

        return [
            'category' => 'relays',
            'slug' => Str::slug($name),
            'name' => $name,
            'sku' => strtoupper(fake()->bothify('FG########')),
            'price' => fake()->numberBetween(100, 1500),
            'available' => true,
            'image' => null,
            'gallery' => [],
            'tags' => ['wifi'],
            'specs' => [],
            'featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (): array => ['featured' => true]);
    }

    public function inCategory(string $category): static
    {
        return $this->state(fn (): array => ['category' => $category]);
    }
}
