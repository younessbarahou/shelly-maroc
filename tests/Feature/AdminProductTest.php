<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login_page(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_users_cannot_access_the_product_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_admin_can_sign_in_and_open_the_product_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'secure-password',
        ]);

        $this->get(route('admin.login'))->assertOk();

        $this->post(route('admin.login.attempt'), [
            'email' => $admin->email,
            'password' => 'secure-password',
        ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_add_a_product_from_the_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.products.store'), [
                'name' => 'Shelly Relay Test',
                'slug' => 'shelly-relay-test',
                'category' => 'relays',
                'sku' => 'TEST-001',
                'price' => 450,
                'available' => '0',
                'is_active' => '1',
                'tags' => ['wifi'],
                'translations' => [
                    'fr' => [
                        'tagline' => 'Un relais connecté',
                        'description' => 'Commande un circuit à distance.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'slug' => 'shelly-relay-test',
            'name' => 'Shelly Relay Test',
            'category' => 'relays',
            'price' => 450,
            'available' => false,
            'is_active' => true,
        ]);

        $product = Product::query()->where('slug', 'shelly-relay-test')->firstOrFail();

        $this->assertDatabaseHas('product_translations', [
            'product_id' => $product->id,
            'locale' => 'fr',
            'tagline' => 'Un relais connecté',
        ]);
    }

    public function test_dashboard_shows_hidden_status_for_inactive_products(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Product::factory()->create([
            'name' => 'Hidden relay',
            'is_active' => false,
        ]);

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee(__('admin.products.inactive'));
    }

    public function test_dashboard_paginates_a_long_product_catalog(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Product::factory()->count(21)->create();

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee(__('admin.pagination.summary', [
                'first' => 1,
                'last' => 20,
                'total' => 21,
            ]))
            ->assertSee(route('admin.products.index').'?page=2', false);
    }
}
