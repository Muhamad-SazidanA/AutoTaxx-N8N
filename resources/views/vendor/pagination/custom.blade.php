@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="custom-pagination">
        <ul class="pagination">
            {{-- Previous Button --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link page-nav">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link page-nav"
                        href="{{ $paginator->appends(request()->except('page'))->previousPageUrl() }}" rel="prev"
                        title="Previous">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </li>
            @endif

            {{-- Go to Page Input --}}
            <li class="page-item page-input-wrapper">
                <div class="goto-page">
                    <span class="goto-label">Page</span>
                    <input type="number" class="page-input" min="1" max="{{ $paginator->lastPage() }}"
                        value="{{ $paginator->currentPage() }}" placeholder="{{ $paginator->currentPage() }}"
                        onkeypress="if(event.key === 'Enter') {
                            var page = parseInt(this.value);
                            if(page >= 1 && page <= {{ $paginator->lastPage() }}) {
                                var url = new URL(window.location.href);
                                url.searchParams.set('page', page);
                                window.location.href = url.toString();
                            }
                        }"
                        title="Halaman saat ini dari total {{ $paginator->lastPage() }} halaman" />
                    <span class="goto-separator">/</span>
                    <span class="goto-total">{{ $paginator->lastPage() }}</span>
                </div>
            </li>

            {{-- Next Button --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link page-nav"
                        href="{{ $paginator->appends(request()->except('page'))->nextPageUrl() }}" rel="next"
                        title="Next">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link page-nav">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif

<style>
    /* Modern pagination styling scoped to this component */
    .custom-pagination {
        display: flex;
        justify-content: center;
    }

    .custom-pagination .pagination {
        display: flex;
        align-items: center;
        gap: 14px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .custom-pagination .page-nav {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 10px 14px !important;
        border-radius: 12px !important;
        border: 1px solid #e5e7eb !important;
        background: #fff !important;
        color: #1f2937 !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06) !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease, background-color 0.15s ease !important;
    }

    .custom-pagination .page-item.disabled .page-nav {
        opacity: 0.5 !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
    }

    .custom-pagination .page-link.page-nav:hover {
        transform: translateY(-1px) !important;
        border-color: #cfd3da !important;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.10) !important;
    }

    .custom-pagination .page-link.page-nav:active {
        transform: translateY(0) !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08) !important;
    }

    .custom-pagination .nav-icon {
        width: 16px;
        height: 16px;
    }

    /* Go to page input matches other controls */
    .custom-pagination .goto-page {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    .custom-pagination .goto-label {
        color: #6b7280;
        font-weight: 600;
    }

    .custom-pagination .goto-separator {
        color: #9ca3af;
        font-weight: 600;
    }

    .custom-pagination .goto-total {
        color: #374151;
        font-weight: 600;
    }

    .custom-pagination .page-input {
        width: 54px;
        height: 34px;
        padding: 6px 8px;
        text-align: center;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        font-weight: 600;
        color: #374151;
        background: #fff;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .custom-pagination .page-input:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
    }

    /* Responsive tweaks */
    @media (max-width: 480px) {
        .custom-pagination .pagination {
            gap: 10px;
        }

        .custom-pagination .page-nav {
            padding: 8px 12px;
            border-radius: 10px;
        }

        .custom-pagination .goto-page {
            padding: 8px 12px;
            gap: 8px;
        }

        .custom-pagination .page-input {
            width: 46px;
            height: 30px;
        }
    }
</style>
