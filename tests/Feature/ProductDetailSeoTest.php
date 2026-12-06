<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_page_shows_its_description_and_seo_metadata(): void
    {
        $product = Product::factory()->create([
            'name' => 'Shelly SEO Test Relay',
        ]);
        $tagline = 'Compact Wi-Fi relay';
        $description = 'Shelly SEO Test Relay controls a connected circuit and reports its energy use.';
        $metaTitle = 'Shelly SEO Test Relay | Shelly Maroc';
        $metaDescription = 'Control a connected circuit with Shelly SEO Test Relay and monitor energy use.';

        $product->translations()->create([
            'locale' => 'en',
            'tagline' => $tagline,
            'description' => $description,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
        ]);

        $this->get(route('en.product', $product))
            ->assertOk()
            ->assertSee($description)
            ->assertSee('<title>'.$metaTitle.'</title>', false)
            ->assertSee('<meta name="description" content="'.$metaDescription.'">', false)
            ->assertSee('<meta property="og:description" content="'.$metaDescription.'">', false)
            ->assertSee('<meta name="twitter:description" content="'.$metaDescription.'">', false)
            ->assertSee('"description":"'.$description.'"', false);
    }

    public function test_product_page_generates_localized_description_and_seo_when_translations_are_missing(): void
    {
        $product = Product::factory()->create([
            'name' => 'Shelly SEO Test Relay',
            'category' => 'security',
        ]);
        $description = 'Explore Shelly SEO Test Relay, a Shelly product in our Security range. Contact Shelly Maroc for product guidance, availability and ordering options.';

        $this->get(route('en.product', $product))
            ->assertOk()
            ->assertSee($description)
            ->assertSee('<title>Shelly SEO Test Relay</title>', false)
            ->assertSee('<meta name="description" content="'.$description.'">', false)
            ->assertSee('"description":"'.$description.'"', false);
    }

    public function test_product_page_renders_metadata_labels_in_each_supported_locale(): void
    {
        $product = Product::factory()->create([
            'category' => 'security',
            'sku' => 'TEST-123',
        ]);
        $labels = [
            'en' => ['SKU', 'Category', 'Security'],
            'fr' => ['Référence', 'Catégorie', 'Sécurité'],
            'es' => ['Referencia', 'Categoría', 'Seguridad'],
            'ar' => ['المرجع', 'الفئة', 'أمان'],
        ];

        foreach ($labels as $locale => [$skuLabel, $categoryLabel, $categoryValue]) {
            $this->get(route($locale.'.product', $product))
                ->assertOk()
                ->assertSee('<dt>'.$skuLabel.'</dt>', false)
                ->assertSee('<dt>'.$categoryLabel.'</dt>', false)
                ->assertSee($categoryValue)
                ->assertDontSee('site.detail.', false);
        }
    }
}
