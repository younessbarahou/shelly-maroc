<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TranslationCompletenessTest extends TestCase
{
    /**
     * @return array<int, string>
     */
    private function flatten(array $translations, string $prefix = ''): array
    {
        $keys = [];

        foreach ($translations as $key => $value) {
            $fullKey = $prefix === '' ? (string) $key : $prefix.'.'.$key;

            if (is_array($value)) {
                $keys = array_merge($keys, $this->flatten($value, $fullKey));
            } else {
                $keys[] = $fullKey;
            }
        }

        sort($keys);

        return $keys;
    }

    public function test_all_locales_expose_the_same_translation_keys(): void
    {
        $reference = $this->flatten(require lang_path('fr/site.php'));

        foreach (['en', 'ar', 'es'] as $locale) {
            $keys = $this->flatten(require lang_path($locale.'/site.php'));

            $this->assertSame(
                $reference,
                $keys,
                "The [$locale] translation file does not match the French structure.",
            );
        }
    }

    public function test_no_translation_value_is_empty(): void
    {
        foreach (array_keys(supported_locales()) as $locale) {
            $this->assertNoEmptyValues(require lang_path($locale.'/site.php'), $locale);
        }
    }

    private function assertNoEmptyValues(array $translations, string $locale, string $prefix = ''): void
    {
        foreach ($translations as $key => $value) {
            $fullKey = $prefix === '' ? (string) $key : $prefix.'.'.$key;

            if (is_array($value)) {
                $this->assertNoEmptyValues($value, $locale, $fullKey);

                continue;
            }

            $this->assertNotSame('', trim((string) $value), "[$locale] translation [$fullKey] is empty.");
        }
    }

    public function test_every_catalog_entry_is_fully_translated(): void
    {
        $products = json_decode(
            (string) File::get(database_path('data/shelly-catalog.json')),
            true,
        );

        $this->assertIsArray($products);
        $this->assertNotEmpty($products);
        $categories = array_unique(array_column($products, 'category'));

        foreach (array_keys(supported_locales()) as $locale) {
            foreach ($categories as $category) {
                $key = 'site.products.categories.'.$category;
                $this->assertNotSame($key, __($key, [], $locale), "[$locale] is missing category [$category].");
            }

            foreach ($products as $product) {
                $translation = $product['translations'][$locale] ?? [];
                $this->assertNotEmpty($translation, "[$locale] is missing translation for [{$product['slug']}].");

                foreach (['tagline', 'description', 'meta_title', 'meta_description'] as $field) {
                    $this->assertNotSame(
                        '',
                        trim((string) ($translation[$field] ?? '')),
                        "[$locale] is missing [$field] for [{$product['slug']}].",
                    );
                }

                foreach ($product['tags'] ?? [] as $tag) {
                    $tagKey = 'site.products.tags.'.$tag;
                    $this->assertNotSame($tagKey, __($tagKey, [], $locale), "[$locale] is missing tag [$tag].");
                }
            }
        }
    }

    public function test_meta_titles_and_descriptions_exist_for_every_page(): void
    {
        foreach (array_keys(supported_locales()) as $locale) {
            foreach (['home', 'products', 'use_cases', 'app', 'quote', 'contact'] as $page) {
                foreach (['title', 'description'] as $field) {
                    $key = 'site.meta.'.$page.'.'.$field;
                    $value = __($key, [], $locale);

                    $this->assertNotSame($key, $value, "[$locale] is missing [$key].");
                    $this->assertNotSame('', trim($value), "[$locale] has an empty [$key].");
                }
            }
        }
    }
}
