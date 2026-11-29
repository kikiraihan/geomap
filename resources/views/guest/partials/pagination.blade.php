{{-- Paginasi bertema lembar peta (dipakai /blog). $paginator = LengthAwarePaginator --}}
@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Halaman artikel">
        @if ($paginator->onFirstPage())
            <span class="pg off mono" aria-disabled="true">←<span class="lbl"> Sebelumnya</span></span>
        @else
            <a class="pg mono" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">←<span class="lbl"> Sebelumnya</span></a>
        @endif

        <ol class="pg-nums">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pg dots mono">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="pg cur mono" aria-current="page">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</span>
                            @else
                                <a class="pg mono" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
        </ol>

        @if ($paginator->hasMorePages())
            <a class="pg mono" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><span class="lbl">Berikutnya </span>→</a>
        @else
            <span class="pg off mono" aria-disabled="true"><span class="lbl">Berikutnya </span>→</span>
        @endif
    </nav>
@endif
