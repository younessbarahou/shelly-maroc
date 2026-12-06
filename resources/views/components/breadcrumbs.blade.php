@props(['items' => []])

@php
    $crumbs = array_merge([['label' => __('site.common.home'), 'url' => lroute('home')]], $items);
    $schemaItems = [];
    foreach ($crumbs as $index => $crumb) {
        $schemaItems[] = array_filter([
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $crumb['label'],
            'item' => $crumb['url'] ?? null,
        ]);
    }
@endphp

<nav class="breadcrumbs" aria-label="Breadcrumb">
    <div class="container">
        <ol>
            @foreach ($crumbs as $crumb)
                <li>
                    @if (! empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    @else
                        <span aria-current="page">{{ $crumb['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</nav>

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $schemaItems,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
