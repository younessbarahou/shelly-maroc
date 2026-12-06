@props(['product'])

@php
    $image = $product->imageUrl();
    $url = lroute('product', ['product' => $product]);
@endphp

<article class="product-card"
         data-category="{{ $product->category }}"
         data-tags="{{ implode(' ', $product->tags ?? []) }}"
         data-price="{{ $product->price }}"
         data-name="{{ $product->name }}"
         data-sort-order="{{ $product->sort_order }}">
    <div class="product-visual {{ $image ? 'product-visual-photo' : '' }}">
        @if ($image)
            <a class="product-photo-link" href="{{ $url }}" tabindex="-1" aria-hidden="true">
                <img class="product-photo" src="{{ $image }}" alt="" width="220" height="220" loading="lazy">
            </a>
        @else
            <x-product-icon :icon="$product->icon()" class="product-icon" />
        @endif
    </div>
    <div class="product-body">
        <h3><a href="{{ $url }}">{{ $product->name }}</a></h3>

        <div class="product-footer">
            <p class="product-price">
                @if ($product->hasPrice())
                    <strong>{{ $product->priceLabel() }} <small>{{ __('site.common.currency') }}</small></strong>
                @else
                    <strong>{{ __('site.products.details') }}</strong>
                @endif
            </p>
            <x-whatsapp-order-button :product="$product" class="product-link" />
        </div>
    </div>
</article>
