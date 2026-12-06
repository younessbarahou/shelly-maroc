@if ($paginator->hasPages())
    <nav class="admin-pagination-nav" role="navigation" aria-label="{{ __('admin.pagination.navigation') }}">
        @if ($paginator->onFirstPage())
            <span class="admin-pagination-control is-disabled" aria-disabled="true">
                {{ __('admin.pagination.previous') }}
            </span>
        @else
            <a class="admin-pagination-control" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                {{ __('admin.pagination.previous') }}
            </a>
        @endif

        <span class="admin-pagination-summary">
            {{ __('admin.pagination.summary', [
                'first' => $paginator->firstItem(),
                'last' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ]) }}
        </span>

        @if ($paginator->hasMorePages())
            <a class="admin-pagination-control" href="{{ $paginator->nextPageUrl() }}" rel="next">
                {{ __('admin.pagination.next') }}
            </a>
        @else
            <span class="admin-pagination-control is-disabled" aria-disabled="true">
                {{ __('admin.pagination.next') }}
            </span>
        @endif
    </nav>
@endif
