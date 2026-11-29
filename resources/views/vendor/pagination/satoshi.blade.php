@if ($paginator->total() > 0)
    <nav class="d-flex flex-wrap align-items-center justify-content-between gap-3 px-6 py-4"
         aria-label="Navigasi halaman">
        <p class="text-sm text-muted mb-0">
            Menampilkan
            <span class="fw-semibold text-heading">{{ $paginator->firstItem() }}</span>–<span
                class="fw-semibold text-heading">{{ $paginator->lastItem() }}</span>
            dari
            <span class="fw-semibold text-heading">{{ $paginator->total() }}</span>
            data
        </p>

        @if ($paginator->hasPages())
            <ul class="pagination pagination-spaced gap-1 mb-0">
                {{-- Sebelumnya --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                           aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></a>
                    </li>
                @endif

                {{-- Nomor halaman --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link">{{ $element }}</span>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Berikutnya --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                           aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></span>
                    </li>
                @endif
            </ul>
        @endif
    </nav>
@endif
