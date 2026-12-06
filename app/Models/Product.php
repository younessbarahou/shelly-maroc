<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category',
        'slug',
        'name',
        'sku',
        'price',
        'available',
        'image',
        'gallery',
        'tags',
        'specs',
        'featured',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'tags' => 'array',
            'specs' => 'array',
            'price' => 'integer',
            'available' => 'boolean',
            'featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<ProductTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(ProductTranslation::class);
    }

    public function translation(?string $locale = null): ?ProductTranslation
    {
        $locale ??= app()->getLocale();

        $translations = $this->relationLoaded('translations')
            ? $this->translations
            : $this->translations()->get();

        return $translations->firstWhere('locale', $locale)
            ?? $translations->firstWhere('locale', default_locale())
            ?? $translations->first();
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    public function imageUrl(): ?string
    {
        if ($this->image === null || $this->image === '') {
            return null;
        }

        return str_starts_with($this->image, 'http')
            ? $this->image
            : asset($this->image);
    }

    /**
     * @return list<string>
     */
    public function galleryUrls(): array
    {
        return collect($this->gallery ?? [])
            ->filter()
            ->map(fn (string $image): string => str_starts_with($image, 'http') ? $image : asset($image))
            ->values()
            ->all();
    }

    public function icon(): string
    {
        return (string) config('catalog.categories.'.$this->category.'.icon', 'relay');
    }

    public function tagline(): string
    {
        return (string) ($this->translation()?->tagline ?? '');
    }

    public function description(): string
    {
        $description = trim((string) ($this->translation()?->description ?? ''));

        if ($description !== '') {
            return $description;
        }

        $translations = $this->relationLoaded('translations')
            ? $this->translations
            : $this->translations()->get();
        $description = trim((string) $translations
            ->first(fn (ProductTranslation $translation): bool => trim((string) $translation->description) !== '')
            ?->description);

        if ($description !== '') {
            return $description;
        }

        return __('site.products.description_fallback', [
            'name' => $this->name,
            'category' => __('site.products.categories.'.$this->category),
        ]);
    }

    public function metaTitle(): string
    {
        $stored = trim((string) ($this->translation()?->meta_title ?? ''));

        // Imported titles are hard-truncated with an ellipsis; rebuild a clean one.
        if ($stored !== '' && ! str_ends_with($stored, '...') && ! str_ends_with($stored, '…')) {
            return Str::limit($stored, 70);
        }

        $title = $this->name;

        if (($tagline = $this->tagline()) !== '') {
            $title .= ' — '.$tagline;
        }

        return Str::limit($title, 70);
    }

    public function metaDescription(): string
    {
        $description = trim((string) ($this->translation()?->meta_description ?? ''));

        return Str::limit($description !== '' ? $description : $this->description(), 160);
    }

    /**
     * Split the description into readable paragraphs.
     *
     * @return list<string>
     */
    public function descriptionParagraphs(int $sentencesPerParagraph = 3): array
    {
        $description = trim($this->description());

        if ($description === '') {
            return [];
        }

        $sentences = preg_split('/(?<=[.!?])\s+/u', $description, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $sentences = array_values(array_filter(array_map('trim', $sentences)));

        return array_map(
            fn (array $chunk): string => implode(' ', $chunk),
            array_chunk($sentences, $sentencesPerParagraph),
        );
    }

    /**
     * Related products from the same category.
     *
     * @return Collection<int, Product>
     */
    public function related(int $limit = 4): Collection
    {
        return static::query()
            ->active()
            ->ordered()
            ->with('translations')
            ->where('category', $this->category)
            ->whereKeyNot($this->getKey())
            ->take($limit)
            ->get();
    }

    public function priceLabel(): string
    {
        return number_format($this->price, 0, ',', ' ');
    }

    public function hasPrice(): bool
    {
        return $this->price > 0;
    }
}
