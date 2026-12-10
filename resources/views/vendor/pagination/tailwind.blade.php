{{-- Override paginasi bawaan Laravel: gaya kaca pil, teks Indonesia. Nomor halaman disembunyikan di ponsel --}}
@if ($paginator->hasPages())
    @php $item = 'h-11 min-w-11 items-center justify-center rounded-full px-3 tabular-nums lg:h-9 lg:min-w-9'; @endphp
    <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3 text-[13px] text-text-secondary">
        <p>Menampilkan <b class="text-text">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</b> dari {{ $paginator->total() }}</p>
        <div class="glass flex flex-wrap items-center gap-1 rounded-full p-1">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="{{ $item }} inline-flex text-text-disabled">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $item }} inline-flex hover:bg-surface hover:text-text">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="{{ $item }} hidden text-text-disabled sm:inline-flex">…</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="{{ $item }} inline-flex bg-primary font-semibold text-text-on-primary">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="{{ $item }} hidden hover:bg-surface hover:text-text sm:inline-flex">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $item }} inline-flex hover:bg-surface hover:text-text">Berikutnya</a>
            @else
                <span aria-disabled="true" class="{{ $item }} inline-flex text-text-disabled">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
