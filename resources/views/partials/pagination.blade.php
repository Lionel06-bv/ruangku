@if($paginator->hasPages())
    <nav class="rk-paginasi" aria-label="{{ __('Navigasi halaman') }}">
        <p class="rk-kecil rk-redup mb-0">
            {{ __('Menampilkan :dari sampai :sampai dari :total', ['dari' => $paginator->firstItem(), 'sampai' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
        </p>
        <ul class="pagination">
            @if($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true"><span class="page-link"><i class="bi bi-chevron-left"></i><span class="visually-hidden">{{ __('Sebelumnya') }}</span></span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="bi bi-chevron-left"></i><span class="visually-hidden">{{ __('Sebelumnya') }}</span></a></li>
            @endif

            @foreach($elements as $element)
                @if(is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                @endif

                @if(is_array($element))
                    @foreach($element as $page => $url)
                        @if($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="bi bi-chevron-right"></i><span class="visually-hidden">{{ __('Berikutnya') }}</span></a></li>
            @else
                <li class="page-item disabled" aria-disabled="true"><span class="page-link"><i class="bi bi-chevron-right"></i><span class="visually-hidden">{{ __('Berikutnya') }}</span></span></li>
            @endif
        </ul>
    </nav>
@endif
