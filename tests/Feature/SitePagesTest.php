<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function pages(): array
    {
        return ['home', 'products', 'use_cases', 'app', 'quote', 'contact'];
    }

    public function test_root_redirects_to_a_supported_locale(): void
    {
        $this->withHeader('Accept-Language', 'fr')
            ->get('/')
            ->assertRedirect(route('fr.home'));

        $this->withHeader('Accept-Language', 'ar')
            ->get('/')
            ->assertRedirect(route('ar.home'));

        $this->withHeader('Accept-Language', 'de')
            ->get('/')
            ->assertRedirect(route(default_locale().'.home'));
    }

    public function test_every_localized_page_renders_successfully(): void
    {
        foreach (array_keys(supported_locales()) as $locale) {
            foreach ($this->pages() as $page) {
                $this->get(route($locale.'.'.$page))
                    ->assertOk()
                    ->assertSee('lang="'.$locale.'"', false);
            }
        }
    }

    public function test_arabic_pages_are_served_right_to_left(): void
    {
        $this->get(route('ar.home'))
            ->assertOk()
            ->assertSee('dir="rtl"', false);
    }

    public function test_pages_expose_hreflang_alternates_and_canonical_urls(): void
    {
        $response = $this->get(route('fr.products'));

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('fr.products').'">', false);

        foreach (array_keys(supported_locales()) as $locale) {
            $response->assertSee('hreflang="'.$locale.'"', false);
        }

        $response->assertSee('hreflang="x-default"', false);
    }

    public function test_sitemap_lists_every_localized_page(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        foreach (array_keys(supported_locales()) as $locale) {
            foreach ($this->pages() as $page) {
                $response->assertSee(route($locale.'.'.$page), false);
            }
        }
    }

    public function test_quote_requests_are_stored_and_redirect_with_confirmation(): void
    {
        $response = $this->post(route('fr.quote.submit'), [
            'name' => 'Amine Berrada',
            'email' => 'amine@example.com',
            'phone' => '+212 600 000 000',
            'city' => 'Casablanca',
            'project_type' => 'home',
            'products' => 'Éclairage du salon',
            'message' => 'Villa de 180 m² à équiper.',
            'consent' => '1',
        ]);

        $response->assertRedirect(route('fr.quote'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'type' => 'quote',
            'email' => 'amine@example.com',
            'city' => 'Casablanca',
            'locale' => 'fr',
            'consent' => true,
        ]);
    }

    public function test_contact_messages_are_stored_and_redirect_with_confirmation(): void
    {
        $response = $this->post(route('en.contact.submit'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Product question',
            'message' => 'Do you ship to Tangier?',
            'consent' => '1',
        ]);

        $response->assertRedirect(route('en.contact'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'type' => 'contact',
            'email' => 'john@example.com',
            'subject' => 'Product question',
            'locale' => 'en',
        ]);
    }

    public function test_forms_require_a_valid_email_and_privacy_consent(): void
    {
        $response = $this->from(route('es.quote'))->post(route('es.quote.submit'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'city' => '',
            'project_type' => 'unknown',
            'consent' => '',
        ]);

        $response->assertRedirect(route('es.quote'));
        $response->assertSessionHasErrors(['name', 'email', 'phone', 'city', 'project_type', 'consent']);

        $this->assertSame(0, ContactMessage::query()->count());
    }
}
