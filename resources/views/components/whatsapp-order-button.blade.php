@props(['product' => null, 'class' => 'button button-primary'])

@php
    $number = preg_replace('/\D+/', '', (string) config('company.whatsapp_href'));
    $message = $product
        ? __('site.products.whatsapp_product_message', ['product' => $product->name])
        : __('site.products.whatsapp_catalog_message');
    $href = $number !== '' ? 'https://wa.me/'.$number.'?text='.rawurlencode($message) : null;
@endphp

@if ($href)
    <a class="{{ $class }}" href="{{ $href }}" target="_blank" rel="noopener noreferrer">
        {{ __('site.products.whatsapp_order') }} <span aria-hidden="true">↗</span>
    </a>
@else
    <button class="{{ $class }} whatsapp-order-pending" type="button" disabled title="{{ __('site.products.whatsapp_pending') }}" aria-label="{{ __('site.products.whatsapp_order') }}. {{ __('site.products.whatsapp_pending') }}">
        {{ __('site.products.whatsapp_order') }}
    </button>
@endif
