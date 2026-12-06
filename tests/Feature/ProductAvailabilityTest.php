<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Support\ProductCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class ProductAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_quote_only_product_hides_stock_status_and_zero_price_offer(): void
    {
        $image = 'https://cdn.shopify.com/s/files/quote-only-product.webp';
        $product = Product::factory()->create([
            'name' => 'Shelly Quote Test',
            'price' => 0,
            'available' => false,
            'image' => $image,
        ]);

        $this->get(route('en.product', $product))
            ->assertOk()
            ->assertSee('Order on WhatsApp')
            ->assertDontSee('Out of stock')
            ->assertDontSee('href="https://wa.me/', false)
            ->assertSee($image)
            ->assertDontSee('"offers":', false)
            ->assertDontSee('"price":0', false);
    }

    public function test_out_of_stock_product_offer_uses_the_correct_structured_availability(): void
    {
        $product = Product::factory()->create([
            'price' => 275,
            'available' => false,
        ]);

        $this->get(route('en.product', $product))
            ->assertOk()
            ->assertSee('"price":275,"priceCurrency":"MAD","availability":"https://schema.org/OutOfStock"', false);
    }

    public function test_catalog_cards_show_photos_pricing_and_product_filters_without_stock_labels(): void
    {
        $image = 'https://cdn.shopify.com/s/files/catalog-quote-product.webp';

        Product::factory()->create([
            'name' => 'Shelly Quote Bundle',
            'price' => 0,
            'available' => false,
            'image' => $image,
            'sort_order' => 0,
        ]);

        Product::factory()->create([
            'name' => 'Shelly Priced Relay',
            'price' => 275,
            'available' => true,
            'sort_order' => 1,
        ]);

        $this->get(route('en.products'))
            ->assertOk()
            ->assertSee('Order on WhatsApp')
            ->assertDontSee('Out of stock')
            ->assertSee('All filters')
            ->assertSee('data-filter-category', false)
            ->assertSee('data-filter-tag', false)
            ->assertSee('data-sort-products', false)
            ->assertSee('src="'.$image.'"', false)
            ->assertSee('data-tags="wifi"', false)
            ->assertDontSee('0 MAD', false);

        $this->assertSame(275, app(ProductCatalog::class)->priceFrom());
    }

    public function test_configured_whatsapp_order_uses_the_product_name_and_normalized_number(): void
    {
        Config::set('company.whatsapp_href', '+212 600 000 000');
        $product = Product::factory()->create(['name' => 'Shelly Relay Test']);
        $message = rawurlencode(__('site.products.whatsapp_product_message', [
            'product' => $product->name,
        ], 'en'));

        $this->get(route('en.product', $product))
            ->assertOk()
            ->assertSee('href="https://wa.me/212600000000?text='.$message.'"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false);
    }
}
