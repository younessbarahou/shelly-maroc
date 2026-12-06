@extends('layouts.app')

@php
    $image = $product->imageUrl();
    $gallery = $product->galleryUrls();
    $images = $image !== null
        ? array_values(array_unique(array_merge([$image], $gallery)))
        : $gallery;
    $productUrl = lroute('product', ['product' => $product]);
@endphp

@section('title', $product->metaTitle())
@section('description', $product->metaDescription())
@if ($image)
    @section('og_image', $image)
@endif

@section('content')
    <x-breadcrumbs :items="[
        ['label' => __('site.nav.products'), 'url' => lroute('products')],
        ['label' => $product->name],
    ]" />

    <section class="product-detail">
        <div class="container product-detail-grid">
            <div class="product-gallery">
                <div class="product-main-media {{ $image ? 'has-photo' : '' }}">
                    @if ($image)
                        <img id="product-main-image" src="{{ $image }}" alt="{{ $product->name }}" width="640" height="640" fetchpriority="high">
                    @else
                        <x-product-icon :icon="$product->icon()" class="product-detail-icon" />
                    @endif
                </div>

                @if (count($images) > 1)
                    <ul class="product-thumbs" aria-label="{{ __('site.products.detail.gallery') }}">
                        @foreach ($images as $index => $galleryImage)
                            <li>
                                <button class="product-thumb {{ $index === 0 ? 'is-active' : '' }}" type="button"
                                        data-product-thumb data-src="{{ $galleryImage }}"
                                        aria-label="{{ __('site.products.detail.gallery') }} {{ $index + 1 }}"
                                        @if ($index === 0) aria-pressed="true" @else aria-pressed="false" @endif>
                                    <img src="{{ $galleryImage }}" alt="" width="76" height="76" loading="lazy">
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="product-summary">
                <p class="eyebrow">{{ __('site.products.categories.'.$product->category) }}</p>
                <h1>{{ $product->name }}</h1>

                @if ($product->tagline() !== '')
                    <p class="product-tagline">{{ $product->tagline() }}</p>
                @endif

                <p class="product-price-large">
                    @if ($product->hasPrice())
                        <strong>{{ $product->priceLabel() }} <small>{{ __('site.common.currency') }}</small></strong>
                        <span>{{ __('site.products.detail.price_note') }}</span>
                    @else
                        <strong>{{ __('site.products.details') }}</strong>
                    @endif
                </p>

                @if (! empty($product->tags))
                    <ul class="product-tags product-tags-large" aria-label="{{ __('site.products.detail.tags_label') }}">
                        @foreach ($product->tags as $tag)
                            <li>{{ __('site.products.tags.'.$tag) }}</li>
                        @endforeach
                    </ul>
                @endif

                <dl class="product-meta">
                    @if ($product->sku)
                        <div>
                            <dt>{{ __('site.products.detail.sku') }}</dt>
                            <dd>{{ $product->sku }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt>{{ __('site.products.detail.category') }}</dt>
                        <dd>{{ __('site.products.categories.'.$product->category) }}</dd>
                    </div>
                </dl>

                <div class="product-actions">
                    <x-whatsapp-order-button :product="$product" class="button button-primary" />
                    <a class="button button-secondary" href="{{ lroute('contact') }}">
                        {{ __('site.products.detail.contact') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    @php
        $paragraphs = $product->descriptionParagraphs();
    @endphp

    @if ($paragraphs !== [])
        <section class="section section-muted">
            <div class="container product-content">
                <div class="product-content-main">
                    <p class="eyebrow">{{ __('site.products.detail.overview') }}</p>
                    <h2>{{ $product->name }}</h2>
                    @foreach ($paragraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if (! empty($product->tags))
                    <aside class="product-highlights">
                        <h3>{{ __('site.products.detail.tags_label') }}</h3>
                        <ul class="check-list">
                            @foreach ($product->tags as $tag)
                                <li>{{ __('site.products.tags.'.$tag) }}</li>
                            @endforeach
                        </ul>
                        <a class="text-link" href="{{ lroute('products') }}">
                            {{ __('site.products.detail.back') }} <span aria-hidden="true">→</span>
                        </a>
                    </aside>
                @endif
            </div>
        </section>
    @endif

    @if ($relatedProducts->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">{{ __('site.products.categories.'.$product->category) }}</p>
                        <h2>{{ __('site.products.detail.related') }}</h2>
                    </div>
                    <a class="text-link" href="{{ lroute('products') }}">
                        {{ __('site.products.detail.back') }} <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="product-grid">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('head')
    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->description(),
            'sku' => $product->sku,
            'image' => $images,
            'category' => __('site.products.categories.'.$product->category),
            'url' => $productUrl,
            'inLanguage' => locale_meta()['hreflang'],
        ];

        if ($product->hasPrice()) {
            $structuredData['offers'] = [
                '@type' => 'Offer',
                'price' => $product->price,
                'priceCurrency' => 'MAD',
                'availability' => $product->available
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'url' => $productUrl,
                'seller' => [
                    '@type' => 'Organization',
                    'name' => config('app.name'),
                ],
            ];
        }
    @endphp
    <script type="application/ld+json">
        {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
