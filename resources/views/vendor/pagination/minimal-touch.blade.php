@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination">
        <style>
            .pagination {
                list-style: none;
                margin: 16px 0;
                padding: 0;
                display: flex;
                gap: 8px;
                flex-wrap: wrap
            }

            .pagination .page-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 44px;
                min-height: 44px;
                padding: 10px 14px;
                border: 1px solid #eee;
                border-radius: 8px;
                text-decoration: none;
                color: #0a58ca;
                background: #fff
            }

            .pagination .page-link:focus {
                outline: 2px solid #0a58ca;
                outline-offset: 2px
            }

            .pagination .disabled .page-link {
                color: #8a8a8a;
                border-color: #f0f0f0;
                background: #fafafa;
                cursor: default
            }
        </style>
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="disabled">
                    <span class="page-link" aria-disabled="true" aria-label="Previous">« Previous</span>
                </li>
            @else
                <li>
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous">« Previous</a>
                </li>
            @endif

            @if ($paginator->hasMorePages())
                <li>
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next">Next »</a>
                </li>
            @else
                <li class="disabled">
                    <span class="page-link" aria-disabled="true" aria-label="Next">Next »</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
