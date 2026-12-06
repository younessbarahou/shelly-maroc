<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportShellyCatalog extends Command
{
    protected $signature = 'catalog:import-shelly
        {--limit= : Only import the first N products (for testing)}
        {--skip-images : Keep official image URLs instead of downloading images}
        {--skip-translation : Do not translate descriptions to Arabic}
        {--force : Re-download images and re-translate everything}';

    protected $description = 'Import the live Shelly product catalog (names, prices, images, descriptions) into database/data/shelly-catalog.json';

    private const COLLECTION_ENDPOINT = 'https://www.shelly.com/collections/all/products.json';

    private const COLLECTION_PAGE_SIZE = 250;

    private const MCP_ENDPOINT = 'https://01c343-77.myshopify.com/api/ucp/mcp';

    private const AGENT_PROFILE = 'https://www.shelly.com/.well-known/ucp';

    private const DATA_FILE = 'database/data/shelly-catalog.json';

    private const IMAGE_DIRECTORY = 'public/images/products';

    /**
     * Products without a store description still need useful, product-specific copy.
     *
     * @var array<string, string>
     */
    private const GENERIC_BODY = [
        'en' => ':name is a Shelly product in the :category range. Contact Shelly Maroc for compatibility guidance, availability and a tailored quote.',
        'fr' => ':name est un produit Shelly de la gamme :category. Contactez Shelly Maroc pour obtenir des conseils sur la compatibilité, vérifier la disponibilité et demander un devis personnalisé.',
        'es' => ':name es un producto Shelly de la categoría :category. Contacta con Shelly Maroc para recibir asesoramiento sobre compatibilidad, consultar la disponibilidad y solicitar un presupuesto personalizado.',
        'ar' => ':name هو منتج Shelly ضمن فئة :category. تواصل مع Shelly Maroc للحصول على المشورة بشأن التوافق والتحقق من التوفر وطلب عرض سعر مناسب.',
    ];

    /**
     * @var array<string, string>
     */
    private const GENERIC_TAGLINE = [
        'en' => 'Shelly smart-home product',
        'fr' => 'Produit Shelly pour maison connectée',
        'es' => 'Producto Shelly para el hogar inteligente',
        'ar' => 'منتج Shelly للمنازل الذكية',
    ];

    /**
     * @var array<string, string>
     */
    private const LEGACY_GENERIC_PREFIXES = [
        'en' => 'Available from Shelly Maroc with local advice',
        'fr' => 'Disponible chez Shelly Maroc avec conseils locaux',
        'es' => 'Disponible en Shelly Maroc con asesoramiento local',
        'ar' => 'متوفر لدى Shelly Maroc مع استشارة محلية',
    ];

    /**
     * @var list<string>
     */
    private const COLOR_SUFFIXES = ['white', 'black', 'brown', 'mocha', 'ivory', 'silver', 'grey', 'gray', 'blue', 'red'];

    /**
     * Products highlighted on the homepage, in order of preference.
     *
     * @var list<string>
     */
    private const FEATURED = [
        'shelly-1pm-gen4',
        'shelly-2pm-gen4',
        'shelly-dimmer-gen4',
        'shelly-pro-3em-v2',
        'shelly-plug-pm-gen3-white',
        'shelly-plus-smoke-alarm',
        'shelly-em-gen4',
        'shelly-blu-gateway-gen3',
    ];

    /**
     * The storefront card uses a shorter merchandising title for this bundle.
     *
     * @var array<string, string>
     */
    private const DISPLAY_NAME_OVERRIDES = [
        'smart-light-bundle' => 'Smart Light Bundle',
    ];

    /**
     * Previously imported data, used to avoid re-downloading images and re-translating.
     *
     * @var array<string, array<string, mixed>>
     */
    private array $previous = [];

    public function handle(): int
    {
        $this->loadPreviousData();

        $this->info('Fetching the Shelly catalogue from the official store…');

        $storeProducts = $this->fetchCollection();

        if ($storeProducts === []) {
            $this->error('Could not fetch any product from the Shelly store. Try again later.');

            return self::FAILURE;
        }

        $english = $this->fetchLocale('en');
        $french = $this->fetchLocale('fr');
        $spanish = $this->fetchLocale('es');

        $this->info(sprintf(
            'Fetched %d official listings, with %d English, %d French and %d Spanish Morocco listings.',
            count($storeProducts),
            count($english),
            count($french),
            count($spanish),
        ));

        $products = $this->curate($storeProducts, $english, $french, $spanish);

        if ($this->option('limit')) {
            $products = array_slice($products, 0, (int) $this->option('limit'), true);
        }

        $this->info(sprintf('Importing %d unique Shelly products.', count($products)));

        $catalog = [];

        $this->info('Preparing localized product copy…');
        $translationSets = $this->buildTranslations($products);

        foreach ($products as $slug => $entry) {
            $this->line(' → '.$entry['name']);

            $images = $this->option('skip-images')
                ? array_slice($entry['media'], 0, 3)
                : $this->downloadImages($slug, $entry['media']);

            $translations = $translationSets[$slug];

            $catalog[$slug] = [
                'slug' => $slug,
                'name' => $entry['name'],
                'sku' => $entry['sku'],
                'price' => $entry['price'],
                'available' => $entry['available'],
                'category' => $this->categorize($entry['name'], $slug),
                'featured' => in_array($slug, self::FEATURED, true),
                'image' => $images[0] ?? null,
                'gallery' => array_slice($images, 0, 3),
                'tags' => $this->tags($entry['name'], $entry['description']['en'] ?? ''),
                'specs' => [],
                'translations' => $translations,
            ];
        }

        // Guarantee that the homepage always has featured products, even if the
        // preferred handles disappear from the store.
        $featuredCount = collect($catalog)->where('featured', true)->count();

        if ($featuredCount < 6) {
            $fallbacks = collect($catalog)
                ->reject(fn (array $product): bool => $product['featured'])
                ->sortByDesc('price')
                ->take(6 - $featuredCount);

            foreach ($fallbacks as $slug => $product) {
                $catalog[$slug]['featured'] = true;
            }
        }

        $encoded = json_encode(
            array_values($catalog),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE,
        );

        if ($encoded === false) {
            $this->error('Could not encode the catalogue: '.json_last_error_msg());

            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname(base_path(self::DATA_FILE)));
        File::put(base_path(self::DATA_FILE), $encoded.PHP_EOL);

        $this->newLine();
        $this->info(sprintf('Saved %d products to %s.', count($catalog), self::DATA_FILE));
        $this->info('Run `php artisan db:seed --class=ProductSeeder` to publish them.');

        return self::SUCCESS;
    }

    /**
     * Fetch every listing in the public collection, preserving its storefront order.
     *
     * @return list<array<string, mixed>>
     */
    private function fetchCollection(): array
    {
        $products = [];

        for ($page = 1; $page <= 20; $page++) {
            try {
                $response = $this->http()->get(self::COLLECTION_ENDPOINT, [
                    'limit' => self::COLLECTION_PAGE_SIZE,
                    'page' => $page,
                ]);
            } catch (ConnectionException $exception) {
                $this->error('Could not reach the Shelly product collection: '.$exception->getMessage());

                return [];
            }

            if (! $response->successful()) {
                $this->error(sprintf('The Shelly product collection returned HTTP %d.', $response->status()));

                return [];
            }

            $batch = $response->json('products');

            if (! is_array($batch)) {
                $this->error('The Shelly product collection returned an unexpected response.');

                return [];
            }

            foreach ($batch as $product) {
                $handle = is_array($product) ? (string) ($product['handle'] ?? '') : '';

                if ($handle === '' || isset($products[$handle])) {
                    $this->error('The Shelly product collection contains a missing or duplicate product handle.');

                    return [];
                }

                $products[$handle] = $product;
            }

            $this->line(sprintf('   Store page %d: %d listings', $page, count($products)));

            if (count($batch) < self::COLLECTION_PAGE_SIZE) {
                return array_values($products);
            }
        }

        $this->error('The Shelly product collection exceeded the supported page limit.');

        return [];
    }

    private function loadPreviousData(): void
    {
        $path = base_path(self::DATA_FILE);

        if (! File::exists($path)) {
            return;
        }

        $data = json_decode((string) File::get($path), true);

        foreach ((array) $data as $product) {
            if (isset($product['slug'])) {
                $this->previous[$product['slug']] = $product;
            }
        }
    }

    /**
     * Fetch every listing in a given locale and index it by handle.
     *
     * @return array<string, array<string, mixed>>
     */
    private function fetchLocale(string $locale): array
    {
        $products = [];
        $cursor = null;
        $page = 0;

        do {
            $payload = [
                'jsonrpc' => '2.0',
                'id' => ++$page,
                'method' => 'tools/call',
                'params' => [
                    'name' => 'search_catalog',
                    'arguments' => [
                        'meta' => ['ucp-agent' => ['profile' => self::AGENT_PROFILE]],
                        'catalog' => [
                            'query' => 'shelly',
                            'context' => [
                                'address_country' => 'MA',
                                'language' => $locale,
                                'currency' => 'MAD',
                            ],
                            'pagination' => array_filter([
                                'limit' => 100,
                                'cursor' => $cursor,
                            ]),
                        ],
                    ],
                ],
            ];

            try {
                $response = $this->http()->post(self::MCP_ENDPOINT, $payload);

                if (! $response->successful()) {
                    $this->warn(sprintf('%s request failed with HTTP %d.', $locale, $response->status()));

                    break;
                }

                $result = $response->json('result.content.0.text');

                if (! is_string($result)) {
                    $this->warn('Unexpected response from the Shelly store.');

                    break;
                }

                $result = json_decode($result, true);
            } catch (ConnectionException $exception) {
                $this->warn('Shelly store request failed: '.$exception->getMessage());

                break;
            }

            if (! is_array($result)) {
                $this->warn('Shelly store returned an invalid localized catalog response.');

                break;
            }

            foreach ($result['products'] ?? [] as $product) {
                if (isset($product['handle'])) {
                    $products[$product['handle']] = $product;
                }
            }

            $cursor = ($result['pagination']['has_next_page'] ?? false)
                ? ($result['pagination']['cursor'] ?? null)
                : null;

            $this->line(sprintf('   %s page %d: %d listings', strtoupper($locale), $page, count($products)));

            if ($page >= 20) {
                break;
            }
        } while ($cursor !== null);

        return $products;
    }

    /**
     * Merge Morocco-specific copy and pricing into the ordered storefront list.
     *
     * @param  list<array<string, mixed>>  $storeProducts
     * @param  array<string, array<string, mixed>>  $english
     * @param  array<string, array<string, mixed>>  $french
     * @param  array<string, array<string, mixed>>  $spanish
     * @return array<string, array<string, mixed>>
     */
    private function curate(array $storeProducts, array $english, array $french, array $spanish): array
    {
        $curated = [];

        foreach ($storeProducts as $product) {
            $handle = (string) $product['handle'];
            $regionalProduct = $english[$handle] ?? [];
            $name = self::DISPLAY_NAME_OVERRIDES[$handle]
                ?? $this->cleanName($product['title'] ?? $handle);
            $storeDescription = $this->localizedDescription((string) ($product['body_html'] ?? ''));
            $englishDescription = $storeDescription !== ''
                ? $storeDescription
                : $this->localizedDescription($regionalProduct);
            $media = $this->media($product);

            $curated[$handle] = [
                'name' => $name,
                'sku' => $this->sku($regionalProduct) ?? $this->sku($product),
                'price' => $this->price($regionalProduct),
                'available' => $this->available($product),
                'media' => $media !== [] ? $media : $this->media($regionalProduct),
                'description' => [
                    'en' => $englishDescription,
                    'fr' => $this->localizedDescription($french[$handle] ?? []),
                    'es' => $this->localizedDescription($spanish[$handle] ?? []),
                ],
            ];
        }

        return $curated;
    }

    private function cleanName(string $name): string
    {
        return trim(preg_replace('/\s+/', ' ', $name) ?? $name);
    }

    /**
     * @param  array<string, mixed>  $product
     */
    private function html(array $product): string
    {
        return (string) ($product['description']['html'] ?? '');
    }

    /**
     * @param  array<string, mixed>|string  $product
     */
    private function localizedDescription(array|string $product): string
    {
        $html = is_string($product) ? $product : $this->html($product);

        if (trim($html) === '') {
            return '';
        }

        $text = html_entity_decode(strip_tags(str_replace(['</p>', '</li>', '</h2>', '</h3>', '<br>', '<br/>', '<br />'], ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        return $this->excerpt($text, 1200);
    }

    private function excerpt(string $text, int $limit): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        $cut = mb_substr($text, 0, $limit);
        $lastSentence = mb_strrpos($cut, '. ');

        if ($lastSentence !== false && $lastSentence > (int) ($limit * 0.5)) {
            return mb_substr($cut, 0, $lastSentence + 1);
        }

        return rtrim($cut).'…';
    }

    /**
     * @param  array<string, mixed>  $product
     */
    private function price(array $product): int
    {
        $currency = (string) ($product['price_range']['min']['currency'] ?? '');

        if ($currency !== 'MAD') {
            return 0;
        }

        $amount = $product['price_range']['min']['amount'] ?? null;

        if (! is_numeric($amount)) {
            return 0;
        }

        return (int) round((float) $amount / 100);
    }

    /**
     * @param  array<string, mixed>  $product
     */
    private function sku(array $product): ?string
    {
        $sku = trim((string) ($product['variants'][0]['sku'] ?? ''));

        return $sku !== '' ? $sku : null;
    }

    /**
     * @param  array<string, mixed>  $product
     */
    private function available(array $product): bool
    {
        foreach ($product['variants'] ?? [] as $variant) {
            if (filter_var($variant['available'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $product
     * @return list<string>
     */
    private function media(array $product): array
    {
        if (isset($product['images']) && is_array($product['images'])) {
            return collect($product['images'])
                ->pluck('src')
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        return collect($product['media'] ?? [])
            ->where('type', 'image')
            ->pluck('url')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Build the localized copy for every product, batching translation requests.
     *
     * @param  array<string, array<string, mixed>>  $products
     * @return array<string, array<string, array{tagline: string, description: string, meta_title: string, meta_description: string, source_hash: ?string}>>
     */
    private function buildTranslations(array $products): array
    {
        $sets = [];
        $fallbacks = [];
        $pending = ['fr' => [], 'es' => [], 'ar' => []];

        foreach ($products as $slug => $entry) {
            $category = $this->categorize($entry['name'], $slug);
            $previousTranslations = $this->previous[$slug]['translations'] ?? [];
            $english = $this->translation($entry, 'en', $category, $previousTranslations['en'] ?? null);

            $sets[$slug]['en'] = $this->makeTranslation($entry['name'], $english['tagline'], $english['description'], $category, null, 'en');
            $fallbacks[$slug] = $sets[$slug]['en'];

            foreach (['fr', 'es', 'ar'] as $locale) {
                $native = $this->translation($entry, $locale, $category, $previousTranslations[$locale] ?? null);

                if ($this->isNative($native, $english, $locale)) {
                    $sets[$slug][$locale] = $this->makeTranslation($entry['name'], $native['tagline'], $native['description'], $category, null, $locale);

                    continue;
                }

                $sourceHash = md5($english['description'].'|'.$english['tagline']);
                $previous = $this->previous[$slug]['translations'][$locale] ?? null;

                if (! $this->option('force') && is_array($previous) && ($previous['source_hash'] ?? null) === $sourceHash) {
                    $sets[$slug][$locale] = $this->makeTranslation(
                        $entry['name'],
                        (string) ($previous['tagline'] ?? ''),
                        (string) ($previous['description'] ?? ''),
                        $category,
                        $sourceHash,
                        $locale,
                    );

                    continue;
                }

                if ($this->option('skip-translation')) {
                    $sets[$slug][$locale] = $fallbacks[$slug];

                    continue;
                }

                $pending[$locale][$slug] = [
                    'hash' => $sourceHash,
                    'texts' => [$english['tagline'], $english['description']],
                ];
            }
        }

        foreach ($pending as $locale => $items) {
            if ($items === []) {
                continue;
            }

            $this->info(sprintf('Translating %d products to %s…', count($items), strtoupper($locale)));
            $translations = $this->translateMany($items, $locale);

            foreach ($items as $slug => $item) {
                [$tagline, $description] = $translations[$slug] ?? [null, null];

                if ($tagline === null || $description === null) {
                    $sets[$slug][$locale] = $fallbacks[$slug];

                    continue;
                }

                $sets[$slug][$locale] = $this->makeTranslation(
                    $products[$slug]['name'],
                    $tagline,
                    $description,
                    $this->categorize($products[$slug]['name'], $slug),
                    $item['hash'],
                    $locale,
                );
            }
        }

        return $sets;
    }

    /**
     * @param  array{tagline: string, description: string}  $native
     * @param  array{tagline: string, description: string}  $english
     */
    private function isNative(array $native, array $english, string $locale): bool
    {
        if ($locale === 'en') {
            return true;
        }

        if ($native['description'] === '') {
            return false;
        }

        return mb_substr($native['description'], 0, 48) !== mb_substr($english['description'], 0, 48);
    }

    /**
     * @return array{tagline: string, description: string, meta_title: string, meta_description: string, source_hash: ?string}
     */
    private function makeTranslation(string $name, string $tagline, string $description, string $category, ?string $sourceHash = null, string $locale = 'en'): array
    {
        $tagline = trim($tagline);
        $description = trim($description);
        $body = $this->body($description, $name, $tagline);

        if ($body === '') {
            $body = $this->genericDescription($name, $category, $locale);
        }

        $title = trim($name.' — '.$tagline);

        if (mb_strlen($title) > 70) {
            $available = max(20, 70 - mb_strlen($name.' — '));
            $short = Str::limit($tagline, $available, '');
            $short = trim((string) preg_replace('/\s+\S*$/u', '', $short), " \t\n\r\0\x0B–—:-");
            $title = trim($name.' — '.$short, " \t\n\r\0\x0B–—:-");
        }

        $title = Str::limit($title, 70);

        return [
            'tagline' => $tagline,
            'description' => $body,
            'meta_title' => $title,
            'meta_description' => Str::limit($body, 155),
            'source_hash' => $sourceHash,
        ];
    }

    /**
     * Remove the duplicated "{name} – {tagline}" lead from a description.
     */
    private function body(string $description, string $name, string $tagline): string
    {
        $text = trim($description);

        foreach ([$name.' – ', $name.' — ', $name.' - ', $name.': ', $name.' : '] as $prefix) {
            if (mb_stripos($text, $prefix) === 0) {
                $text = (string) mb_substr($text, mb_strlen($prefix));

                break;
            }
        }

        if ($tagline !== '' && mb_stripos($text, $tagline) === 0) {
            $text = (string) mb_substr($text, mb_strlen($tagline));
        }

        return trim($text, " \t\n\r\0\x0B–—:-.");
    }

    /**
     * @param  array<string, mixed>  $entry
     * @param  array<string, mixed>|null  $previous
     * @return array{tagline: string, description: string}
     */
    private function translation(array $entry, string $locale, string $category, ?array $previous = null): array
    {
        $name = (string) $entry['name'];
        $description = $this->localizedDescription($entry['description'][$locale] ?? '');

        if ($description === '' && $locale !== 'en') {
            $description = $this->localizedDescription($entry['description']['en'] ?? '');
        }

        if ($description === '') {
            $previousDescription = $this->localizedDescription($previous['description'] ?? '');
            $previousTagline = trim((string) ($previous['tagline'] ?? ''));

            if ($previousDescription !== '' && ! $this->isGenericFallbackDescription($previousDescription, $previousTagline, $locale)) {
                return [
                    'tagline' => $previousTagline ?: $this->tagline($name, $previousDescription),
                    'description' => $previousDescription,
                ];
            }

            return [
                'tagline' => self::GENERIC_TAGLINE[$locale] ?? self::GENERIC_TAGLINE['en'],
                'description' => $this->genericDescription($name, $category, $locale),
            ];
        }

        return [
            'tagline' => $this->tagline($name, $description),
            'description' => $description,
        ];
    }

    private function isGenericFallbackDescription(string $description, string $tagline, string $locale): bool
    {
        return in_array($tagline, self::GENERIC_TAGLINE, true)
            || str_starts_with($description, self::LEGACY_GENERIC_PREFIXES[$locale] ?? '')
            || str_starts_with($description, 'Shelly smart device for homes and businesses in Morocco.');
    }

    private function genericDescription(string $name, string $category, string $locale): string
    {
        return strtr(self::GENERIC_BODY[$locale] ?? self::GENERIC_BODY['en'], [
            ':name' => $name,
            ':category' => (string) __('site.products.categories.'.$category, [], $locale),
        ]);
    }

    /**
     * Translate every pending tagline and description, batching texts together.
     *
     * @param  array<string, array{hash: string, texts: array{0: string, 1: string}}>  $items
     * @return array<string, array{0: ?string, 1: ?string}>
     */
    private function translateMany(array $items, string $locale): array
    {
        $flat = [];
        $results = [];

        foreach ($items as $slug => $item) {
            $results[$slug] = ['', ''];

            foreach ($item['texts'] as $index => $text) {
                if (trim($text) === '') {
                    continue;
                }

                $flat[] = ['slug' => $slug, 'index' => $index, 'text' => $text];
            }
        }

        $chunks = [];
        $current = [];
        $length = 0;

        foreach ($flat as $entry) {
            $size = strlen(rawurlencode($entry['text']));

            if ($current !== [] && ($length + $size > 4800 || count($current) >= 16)) {
                $chunks[] = $current;
                $current = [];
                $length = 0;
            }

            $current[] = $entry;
            $length += $size + 8;
        }

        if ($current !== []) {
            $chunks[] = $current;
        }

        foreach ($chunks as $chunk) {
            $translated = $this->requestTranslations(array_column($chunk, 'text'), $locale);

            if ($translated === null) {
                $this->warn(sprintf('   Could not translate a batch to %s.', strtoupper($locale)));

                continue;
            }

            foreach ($chunk as $position => $entry) {
                $results[$entry['slug']][$entry['index']] = $translated[$position] ?? null;
            }

            usleep(250000);
        }

        return $results;
    }

    /**
     * @param  list<string>  $texts
     * @return list<?string>|null
     */
    private function requestTranslations(array $texts, string $locale): ?array
    {
        $query = 'client=gtx&sl=en&tl='.rawurlencode($locale).'&dt=t';

        foreach ($texts as $text) {
            $query .= '&q='.rawurlencode($text);
        }

        $url = 'https://translate.googleapis.com/translate_a/t?'.$query;

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $handle = curl_init($url);

            curl_setopt_array($handle, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 60,
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36',
                CURLOPT_HTTPHEADER => ['Accept: */*'],
            ]);

            $body = curl_exec($handle);
            $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
            $error = curl_error($handle);

            curl_close($handle);

            if ($error !== '' || $body === false) {
                $this->warn('   Translation request failed: '.$error);
                sleep($attempt);

                continue;
            }

            if ($status === 200) {
                $data = json_decode((string) $body, true);

                if (is_string($data)) {
                    $data = [$data];
                }

                if (is_array($data) && count($data) === count($texts)) {
                    return array_map(
                        fn (mixed $item): ?string => is_string($item) && trim($item) !== '' ? trim($item) : null,
                        $data,
                    );
                }
            }

            if ($status === 429) {
                $this->warn(sprintf('   Translation rate limit (%s), backing off…', strtoupper($locale)));
            }

            sleep($attempt * 2);
        }

        return null;
    }

    private function tagline(string $name, string $description): string
    {
        $text = trim($description);

        if ($text === '') {
            return '';
        }

        $baseName = preg_replace('/\s+('.implode('|', self::COLOR_SUFFIXES).')$/i', '', $name) ?? $name;

        // Most descriptions read "{name} – {tagline} {name} is ...".
        foreach (array_unique([$name, $baseName]) as $candidate) {
            $stripped = preg_replace('/^'.preg_quote($candidate, '/').'\s*[–—:\-]\s*/u', '', $text);

            if (is_string($stripped) && $stripped !== $text) {
                $text = $stripped;

                break;
            }
        }

        // Cut everything from the next mention of the product name onwards.
        foreach (array_unique([$name, $baseName]) as $candidate) {
            $position = mb_strpos($text, $candidate);

            if ($position !== false && $position > 0) {
                $text = mb_substr($text, 0, $position);

                break;
            }
        }

        // Cut at a connector that starts the descriptive sentence.
        $text = preg_replace('/\s+(The|This|With|Con|El|La|Le|Les|Il|Lo|Der|Die|Das)\s+.*$/su', '', $text) ?? $text;

        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        $text = trim($text, " \t\n\r\0\x0B–—:-");

        if ($text === '' || mb_strlen($text) > 120) {
            $sentence = Str::of($description)->before('. ')->trim();
            $text = trim(str_ireplace($name, '', (string) $sentence), " \t\n\r\0\x0B–—:-");
        }

        return Str::limit($text, 110);
    }

    /**
     * @param  list<string>  $urls
     * @return list<string>
     */
    private function downloadImages(string $slug, array $urls): array
    {
        $paths = [];
        $directory = base_path(self::IMAGE_DIRECTORY);
        File::ensureDirectoryExists($directory);

        foreach (array_slice($urls, 0, 3) as $index => $url) {
            $extension = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) ?: 'jpg';
            $extension = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'avif'], true) ? $extension : 'jpg';
            $filename = $index === 0 ? $slug.'.'.$extension : $slug.'-'.($index + 1).'.'.$extension;
            $relative = 'images/products/'.$filename;

            if (! $this->option('force') && File::exists($directory.DIRECTORY_SEPARATOR.$filename)) {
                $paths[] = $relative;

                continue;
            }

            try {
                $response = $this->http()->timeout(60)->get($url);

                if (! $response->successful()) {
                    $this->warn('   Could not download '.$url);
                    $paths[] = $url;

                    continue;
                }

                File::put($directory.DIRECTORY_SEPARATOR.$filename, $response->body());
                $paths[] = $relative;
            } catch (ConnectionException $exception) {
                $this->warn('   Image download failed: '.$exception->getMessage());
                $paths[] = $url;
            }
        }

        return $paths;
    }

    private function categorize(string $name, string $slug): string
    {
        $haystack = Str::lower($name.' '.$slug);

        $accessories = [
            'add-on', 'addon', 'bypass', 'current transf', 'current-transf', 'cable', 'frame',
            'adapter', 'bracket', 'sticker', 'power supply', 'usb charger', 'wall switch with',
            'wall socket', 'button black', 'button white', 'decoupler', 'sensor add-on',
            'wall display stand', 'splitter', 'powerbase', 'power base',
        ];

        foreach ($accessories as $needle) {
            if (str_contains($haystack, $needle)) {
                return 'accessories';
            }
        }

        if (preg_match('/(dimmer|bulb|vintage|duo|nolu|rgbw)/', $haystack) === 1) {
            return 'lighting';
        }

        if (preg_match('/(smoke|gas|flood|leak|camera|motion|presence|door|window|security)/', $haystack) === 1) {
            return 'security';
        }

        if (preg_match('/(thermostat|trv|h&t|h & t|temperature|humidity|heating)/', $haystack) === 1) {
            return 'climate';
        }

        if (preg_match('/(\bem\b|em-|3em|energy|plug|power strip|socket|meter|consumption)/', $haystack) === 1) {
            return 'energy';
        }

        if (preg_match('/(display|gateway|lan switch|ir controller|remote|button|the pill|i4|uni|scene|controller|decoupler)/', $haystack) === 1) {
            return 'control';
        }

        return 'relays';
    }

    /**
     * @return list<string>
     */
    private function tags(string $name, string $description): array
    {
        $haystack = Str::lower($name.' '.$description);
        $tags = [];

        if (str_contains($haystack, 'blu ')) {
            $tags[] = 'bluetooth';
            $tags[] = 'battery';
        } elseif (str_contains($haystack, 'wave ')) {
            $tags[] = 'zigbee';
        } else {
            $tags[] = 'wifi';
        }

        if (preg_match('/gen ?4/', $haystack) === 1) {
            $tags[] = 'matter';
        }

        if (preg_match('/(pm\b|power monitoring|power metering|energy metering|\bem\b|3em|consumption)/', $haystack) === 1) {
            $tags[] = 'metering';
        }

        if (str_contains($haystack, 'pro ') || str_contains($haystack, 'din')) {
            $tags[] = 'din';
        }

        if (preg_match('/(dimmer|dimmable|bulb|vintage|rgbw|multicolor)/', $haystack) === 1) {
            $tags[] = 'dimmable';
        }

        if (preg_match('/(rgbw|multicolor)/', $haystack) === 1) {
            $tags[] = 'rgbw';
        }

        if (str_contains($haystack, 'display')) {
            $tags[] = 'display';
        }

        if (str_contains($haystack, '3em') || str_contains($haystack, 'three-phase')) {
            $tags[] = '3phase';
        }

        if (preg_match('/\b16 ?a\b/', $haystack) === 1) {
            $tags[] = '16a';
        }

        if (preg_match('/\b(63|80|120|400) ?a\b/', $haystack) === 1) {
            $tags[] = 'clamp';
        }

        if (preg_match('/(trv|thermostat|heating)/', Str::lower($name)) === 1) {
            $tags[] = 'heating';
        }

        return array_values(array_unique($tags));
    }

    private function http(): PendingRequest
    {
        return Http::withHeaders([
            'User-Agent' => 'ShellyMarocCatalogBot/1.0 (+https://shelly-maroc.ma)',
            'Accept' => 'application/json, image/*;q=0.9, */*;q=0.8',
        ])->timeout(60);
    }
}
