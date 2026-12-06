<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductCatalog
{
    /**
     * @var Collection<int, Product>|null
     */
    private ?Collection $products = null;

    /**
     * Every active product, ordered for display.
     *
     * @return Collection<int, Product>
     */
    public function all(): Collection
    {
        return $this->products ??= Product::query()
            ->active()
            ->ordered()
            ->with('translations')
            ->get();
    }

    /**
     * Products highlighted on the homepage.
     *
     * @return Collection<int, Product>
     */
    public function featured(int $limit = 6): Collection
    {
        return $this->all()
            ->where('featured', true)
            ->take($limit)
            ->values();
    }

    /**
     * Filterable product categories with their icon.
     *
     * @return array<string, array<string, mixed>>
     */
    public function categories(): array
    {
        return config('catalog.categories', []);
    }

    /**
     * @return Collection<int, Product>
     */
    public function byCategory(string $category): Collection
    {
        if ($category === 'all') {
            return $this->all();
        }

        return $this->all()
            ->where('category', $category)
            ->values();
    }

    public function count(): int
    {
        return $this->all()->count();
    }

    public function priceFrom(): int
    {
        return (int) ($this->all()->where('price', '>', 0)->min('price') ?? 0);
    }
}
