@extends('layouts.app')

@section('content')
    <x-breadcrumbs :items="[['label' => __('site.nav.products')]]" />

    <section class="page-hero">
        <div class="container page-hero-inner">
            <div class="page-hero-copy">
                <p class="eyebrow">{{ __('site.products.eyebrow') }}</p>
                <h1>{{ __('site.products.title') }}</h1>
                <p class="page-hero-text">{{ __('site.products.intro') }}</p>
                <div class="page-hero-actions">
                    <x-whatsapp-order-button class="button button-primary" />
                    <a class="button button-secondary" href="{{ lroute('use_cases') }}">{{ __('site.nav.use_cases') }}</a>
                </div>
            </div>
            <ul class="page-hero-stats">
                <li>
                    <strong>{{ $products->count() }}</strong>
                    <span>{{ __('site.home.stats.products') }}</span>
                </li>
                <li>
                    @if ($priceFrom > 0)
                        <strong>{{ number_format($priceFrom, 0, ',', ' ') }}</strong>
                        <span>{{ __('site.common.currency') }} · {{ __('site.products.price_from') }}</span>
                    @else
                        <strong>{{ __('site.products.details') }}</strong>
                    @endif
                </li>
                <li>
                    <strong>2</strong>
                    <span>{{ __('site.common.warranty') }}</span>
                </li>
            </ul>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @php
                $filterTags = $products->flatMap(fn ($product) => $product->tags ?? [])->unique()->sort()->values();
            @endphp

            <nav class="catalog-categories" aria-label="{{ __('site.products.filters_label') }}" role="group">
                <button class="catalog-category is-active" type="button" data-filter="all" aria-pressed="true">
                    <x-product-icon icon="control" class="catalog-category-icon" />
                    <span>{{ __('site.products.categories.all') }}</span>
                </button>
                @foreach ($categories as $key => $category)
                    <button class="catalog-category" type="button" data-filter="{{ $key }}" aria-pressed="false">
                        <x-product-icon :icon="$category['icon']" class="catalog-category-icon" />
                        <span>{{ __('site.products.categories.'.$key) }}</span>
                    </button>
                @endforeach
            </nav>

            <div class="catalog-controls">
                <details class="catalog-filter-dropdown">
                    <summary class="catalog-filter-toggle">
                        <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                            <path d="M3 5h14M5.5 10h9M8 15h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                        <span>{{ __('site.products.all_filters') }}</span>
                        <span class="filter-selected-count" data-selected-filter-count hidden>0</span>
                    </summary>
                    <div class="catalog-filter-panel">
                        <div class="catalog-filter-groups">
                            <fieldset>
                                <legend>{{ __('site.products.filter_product_type') }}</legend>
                                @foreach ($categories as $key => $category)
                                    <label class="catalog-filter-option">
                                        <input type="checkbox" value="{{ $key }}" data-filter-category>
                                        <span>{{ __('site.products.categories.'.$key) }}</span>
                                        <span class="catalog-filter-count">{{ $products->where('category', $key)->count() }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                            <fieldset>
                                <legend>{{ __('site.products.filter_technology') }}</legend>
                                @foreach ($filterTags as $tag)
                                    <label class="catalog-filter-option">
                                        <input type="checkbox" value="{{ $tag }}" data-filter-tag>
                                        <span>{{ __('site.products.tags.'.$tag) }}</span>
                                        <span class="catalog-filter-count">{{ $products->filter(fn ($product) => in_array($tag, $product->tags ?? [], true))->count() }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                        </div>
                        <button class="catalog-filter-clear" type="button" data-clear-filters>
                            {{ __('site.products.clear_filters') }}
                        </button>
                    </div>
                </details>

                <p class="product-count"
                   data-product-count
                   data-count-template="{{ __('site.products.results', ['count' => ':count']) }}"
                   aria-live="polite">
                    {{ __('site.products.results', ['count' => $products->count()]) }}
                </p>

                <div class="catalog-sort">
                    <label for="product-sort">{{ __('site.products.sort_by') }}</label>
                    <select id="product-sort" data-sort-products>
                        <option value="featured">{{ __('site.products.sort_featured') }}</option>
                        <option value="name-asc">{{ __('site.products.sort_name_asc') }}</option>
                        <option value="name-desc">{{ __('site.products.sort_name_desc') }}</option>
                        <option value="price-asc">{{ __('site.products.sort_price_asc') }}</option>
                        <option value="price-desc">{{ __('site.products.sort_price_desc') }}</option>
                    </select>
                </div>
            </div>

            <h2 class="sr-only">{{ __('site.products.grid_title') }}</h2>

            <div class="product-grid product-grid-wide">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <p class="catalog-empty" data-filter-empty hidden>{{ __('site.products.empty') }}</p>

            <p class="product-note">{{ __('site.products.quote_note') }}</p>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container help-panel">
            <div class="help-copy">
                <p class="eyebrow">{{ __('site.products.eyebrow') }}</p>
                <h2>{{ __('site.products.help.title') }}</h2>
                <p>{{ __('site.products.help.text') }}</p>
            </div>
            <div class="help-actions">
                <a class="button button-primary" href="{{ lroute('quote') }}">{{ __('site.products.help.cta') }} <span aria-hidden="true">→</span></a>
                <a class="button button-secondary" href="tel:{{ config('company.phone_href') }}">{{ __('site.common.call') }} {{ config('company.phone') }}</a>
            </div>
        </div>
    </section>
@endsection

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => __('site.products.title'),
            'numberOfItems' => $products->count(),
            'itemListElement' => $products->values()->map(fn (\App\Models\Product $product, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => array_merge([
                    '@type' => 'Product',
                    'name' => $product->name,
                    'description' => $product->tagline() ?: str()->limit($product->description(), 160),
                    'category' => __('site.products.categories.'.$product->category),
                    'url' => lroute('product', ['product' => $product]),
                ], $product->imageUrl() !== null ? ['image' => $product->imageUrl()] : [], $product->hasPrice() ? [
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => $product->price,
                        'priceCurrency' => 'MAD',
                        'availability' => $product->available
                            ? 'https://schema.org/InStock'
                            : 'https://schema.org/OutOfStock',
                        'url' => lroute('product', ['product' => $product]),
                    ],
                ] : []),
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
