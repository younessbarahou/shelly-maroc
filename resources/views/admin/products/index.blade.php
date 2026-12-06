@extends('layouts.admin')

@section('title', __('admin.dashboard.title'))

@section('content')
    <div class="admin-container">
        <div class="admin-page-head">
            <div>
                <h1>{{ __('admin.dashboard.title') }}</h1>
                <p>{{ __('admin.dashboard.subtitle') }}</p>
            </div>
            <a class="admin-button admin-button-primary" href="{{ route('admin.products.create') }}">
                + {{ __('admin.dashboard.new') }}
            </a>
        </div>

        <div class="admin-card">
            @if ($products->isEmpty())
                <p class="admin-empty">{{ __('admin.dashboard.empty') }}</p>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.products.image') }}</th>
                                <th>{{ __('admin.products.name') }}</th>
                                <th>{{ __('admin.products.category') }}</th>
                                <th>{{ __('admin.products.price') }}</th>
                                <th>{{ __('admin.products.status') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>
                                        @if ($product->imageUrl())
                                            <img class="admin-thumb" src="{{ $product->imageUrl() }}" alt="" width="52" height="52" loading="lazy">
                                        @else
                                            <span class="admin-thumb-empty" aria-hidden="true">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="admin-product-name">{{ $product->name }}</span>
                                        <span class="admin-product-slug">{{ $product->slug }}</span>
                                    </td>
                                    <td>{{ __('site.products.categories.'.$product->category) }}</td>
                                    <td>
                                        @if ($product->hasPrice())
                                            {{ $product->priceLabel() }} {{ __('site.common.currency') }}
                                        @else
                                            {{ __('site.products.details') }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->is_active)
                                            <span class="admin-badge admin-badge-on">{{ __('admin.products.active') }}</span>
                                        @else
                                            <span class="admin-badge admin-badge-off">{{ __('admin.products.inactive') }}</span>
                                        @endif
                                        @if ($product->available)
                                            <span class="admin-badge admin-badge-on">{{ __('admin.products.in_stock') }}</span>
                                        @else
                                            <span class="admin-badge admin-badge-off">{{ __('admin.products.out_of_stock') }}</span>
                                        @endif
                                        @if ($product->featured)
                                            <span class="admin-badge admin-badge-feature">{{ __('admin.products.featured_label') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="admin-actions">
                                            <a class="admin-button admin-button-ghost" href="{{ route('admin.products.edit', $product) }}">
                                                {{ __('admin.products.edit') }}
                                            </a>
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                                  onsubmit="return confirm(@js(__('admin.products.delete_confirm')));">
                                                @csrf
                                                @method('DELETE')
                                                <button class="admin-button admin-button-danger" type="submit">
                                                    {{ __('admin.products.delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="admin-pagination">
                    {{ $products->links('admin.products.pagination') }}
                </div>
            @endif
        </div>
    </div>
@endsection
