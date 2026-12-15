@if ($paginator->hasPages())
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3 w-100">

        {{-- Info Minimalis --}}
        <div class="text-secondary mb-2 mb-md-0" style="font-size: 0.8rem;">
            Menampilkan
            <span class="text-dark fw-bold">{{ $paginator->firstItem() }}</span>
            -
            <span class="text-dark fw-bold">{{ $paginator->lastItem() }}</span>
            dari
            <span class="text-dark fw-bold">{{ $paginator->total() }}</span> Data.
        </div>

        {{-- Pagination --}}
        <nav aria-label="Page navigation">
            <ul class="pagination m-0 gap-1 align-items-center">

                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled">
                        <span
                            class="page-link border-0 text-muted rounded-2 bg-transparent d-flex justify-content-center align-items-center p-0"
                            style="width: 30px; height: 30px;">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            class="page-link border-0 text-dark rounded-2 bg-light d-flex justify-content-center align-items-center p-0 transition-all"
                            style="width: 30px; height: 30px;" onmouseover="this.classList.add('bg-dark','text-white')"
                            onmouseout="this.classList.remove('bg-dark','text-white')">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Halaman --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled">
                            <span
                                class="page-link border-0 text-muted rounded-2 bg-transparent d-flex justify-content-center align-items-center p-0"
                                style="width: 24px; height: 24px; font-size: 0.7rem;">{{ $element }}</span>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active">
                                    <span
                                        class="page-link border-0 bg-dark text-white shadow-sm rounded-2 d-flex justify-content-center align-items-center p-0"
                                        style="width: 24px; height: 24px; font-size: 0.7rem;">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}"
                                        class="page-link border-0 text-dark rounded-2 bg-light d-flex justify-content-center align-items-center p-0 transition-all"
                                        style="width: 24px; height: 24px; font-size: 0.7rem;"
                                        onmouseover="this.classList.add('bg-dark','text-white')"
                                        onmouseout="this.classList.remove('bg-dark','text-white')">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                            class="page-link border-0 text-dark rounded-2 bg-light d-flex justify-content-center align-items-center p-0 transition-all"
                            style="width: 24px; height: 24px; font-size: 0.7rem;"
                            onmouseover="this.classList.add('bg-dark','text-white')"
                            onmouseout="this.classList.remove('bg-dark','text-white')">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span
                            class="page-link border-0 text-muted rounded-2 bg-transparent d-flex justify-content-center align-items-center p-0"
                            style="width: 24px; height: 24px; font-size: 0.7rem;">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
@endif
