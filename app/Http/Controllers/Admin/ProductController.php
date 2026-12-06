<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()
                ->with('translations')
                ->ordered()
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'available' => true, 'price' => 0]),
            'categories' => config('catalog.categories', []),
            'tags' => config('catalog.tags', []),
            'locales' => supported_locales(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $product = new Product([
            'category' => $data['category'],
            'slug' => $data['slug'],
            'name' => $data['name'],
            'sku' => $data['sku'] ?? null,
            'price' => (int) $data['price'],
            'available' => $request->has('available') ? $request->boolean('available') : true,
            'featured' => $request->boolean('featured'),
            'is_active' => $request->boolean('is_active'),
            'tags' => array_values($data['tags'] ?? []),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        if ($request->hasFile('image')) {
            $product->image = $this->storeFile($request->file('image'), $product->slug);
        }

        $product->gallery = $this->storeGallery($request, $product->slug);
        $product->save();

        $this->syncTranslations($product, $request);

        return redirect()
            ->route('admin.products.index')
            ->with('status', __('admin.products.created', ['name' => $product->name]));
    }

    public function edit(Product $product): View
    {
        $product->load('translations');

        return view('admin.products.form', [
            'product' => $product,
            'categories' => config('catalog.categories', []),
            'tags' => config('catalog.tags', []),
            'locales' => supported_locales(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);

        if ($request->boolean('remove_image')) {
            $this->deleteFile($product->image);
            $product->image = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteFile($product->image);
            $product->image = $this->storeFile($request->file('image'), $data['slug']);
        }

        if ($request->boolean('remove_gallery')) {
            foreach ($product->gallery ?? [] as $image) {
                $this->deleteFile($image);
            }

            $product->gallery = [];
        }

        $gallery = $product->gallery ?? [];

        foreach ($this->storeGallery($request, $data['slug']) as $image) {
            $gallery[] = $image;
        }

        $product->fill([
            'category' => $data['category'],
            'slug' => $data['slug'],
            'name' => $data['name'],
            'sku' => $data['sku'] ?? null,
            'price' => (int) $data['price'],
            'available' => $request->has('available') ? $request->boolean('available') : $product->available,
            'featured' => $request->boolean('featured'),
            'is_active' => $request->boolean('is_active'),
            'tags' => array_values($data['tags'] ?? []),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'gallery' => array_values(array_unique($gallery)),
        ]);

        $product->save();

        $this->syncTranslations($product, $request);

        return redirect()
            ->route('admin.products.index')
            ->with('status', __('admin.products.updated', ['name' => $product->name]));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteFile($product->image);

        foreach ($product->gallery ?? [] as $image) {
            $this->deleteFile($image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', __('admin.products.deleted'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255', 'alpha_dash',
                Rule::unique('products', 'slug')->ignore($product?->getKey()),
            ],
            'category' => ['required', 'string', Rule::in(array_keys(config('catalog.categories', [])))],
            'sku' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'available' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', Rule::in(config('catalog.tags', []))],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'translations' => ['nullable', 'array'],
            'translations.*.tagline' => ['nullable', 'string', 'max:255'],
            'translations.*.description' => ['nullable', 'string', 'max:20000'],
            'translations.*.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.*.meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        $data['slug'] = Str::slug($data['slug'] ?: $data['name']) ?: 'produit-'.Str::lower(Str::random(6));

        return $data;
    }

    private function syncTranslations(Product $product, Request $request): void
    {
        foreach (array_keys(supported_locales()) as $locale) {
            $input = $request->input('translations.'.$locale, []);
            $translation = [
                'tagline' => trim((string) ($input['tagline'] ?? '')),
                'description' => trim((string) ($input['description'] ?? '')),
                'meta_title' => trim((string) ($input['meta_title'] ?? '')),
                'meta_description' => trim((string) ($input['meta_description'] ?? '')),
            ];

            if (implode('', $translation) === '') {
                $product->translations()->where('locale', $locale)->delete();

                continue;
            }

            $product->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'tagline' => $translation['tagline'] ?: null,
                    'description' => $translation['description'] ?: null,
                    'meta_title' => $translation['meta_title'] ?: null,
                    'meta_description' => $translation['meta_description'] ?: null,
                ],
            );
        }
    }

    private function storeFile(UploadedFile $file, string $slug): string
    {
        $directory = public_path('images/products');
        File::ensureDirectoryExists($directory);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $extension = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'avif'], true) ? $extension : 'jpg';
        $filename = Str::slug($slug).'-'.Str::lower(Str::random(8)).'.'.$extension;

        $file->move($directory, $filename);

        return 'images/products/'.$filename;
    }

    /**
     * @return list<string>
     */
    private function storeGallery(Request $request, string $slug): array
    {
        $stored = [];

        foreach ($request->file('gallery', []) as $file) {
            if ($file instanceof UploadedFile) {
                $stored[] = $this->storeFile($file, $slug.'-gallery');
            }
        }

        return $stored;
    }

    private function deleteFile(?string $path): void
    {
        if ($path === null || $path === '' || str_starts_with($path, 'http')) {
            return;
        }

        if (! str_starts_with($path, 'images/products/')) {
            return;
        }

        $fullPath = public_path($path);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
