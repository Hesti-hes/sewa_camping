@if ($paginator->hasPages())
    @php($isAdmin = request()->is('admin*'))
    <nav
        role="navigation"
        aria-label="Navigasi Halaman"
        class="flex flex-col sm:flex-row items-center {{ $isAdmin ? 'justify-between' : 'justify-center' }} gap-4 border-t border-black/[0.07] pt-6"
    >
        @if ($isAdmin)
            {{-- Info Jumlah Data (khusus tabel admin) --}}
            <p class="text-xs text-muted tabular-nums">
                Menampilkan
                <strong class="font-semibold text-ink">{{ $paginator->firstItem() }}</strong>&ndash;<strong class="font-semibold text-ink">{{ $paginator->lastItem() }}</strong>
                dari
                <strong class="font-semibold text-ink">{{ $paginator->total() }}</strong> data
            </p>
        @endif

        {{-- Navigasi Mobile --}}
        <div class="flex sm:hidden items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-full border border-black/[0.08] bg-[#F7F7F4] px-4 py-2 text-xs font-semibold text-[#A3A198] cursor-not-allowed">
                    &larr; Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-full border border-black/10 bg-white px-4 py-2 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition">
                    &larr; Sebelumnya
                </a>
            @endif

            <span class="px-2 text-xs font-semibold text-muted tabular-nums">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-full border border-black/10 bg-white px-4 py-2 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition">
                    Berikutnya &rarr;
                </a>
            @else
                <span class="inline-flex items-center rounded-full border border-black/[0.08] bg-[#F7F7F4] px-4 py-2 text-xs font-semibold text-[#A3A198] cursor-not-allowed">
                    Berikutnya &rarr;
                </span>
            @endif
        </div>

        {{-- Navigasi Desktop --}}
        <div class="hidden sm:flex items-center gap-1.5">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center gap-1.5 rounded-full border border-black/[0.08] bg-[#F7F7F4] px-3.5 py-2 text-xs font-semibold text-[#A3A198] cursor-not-allowed">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                    <span>Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white px-3.5 py-2 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                    <span>Sebelumnya</span>
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-9 min-w-9 items-center justify-center px-2 text-xs font-semibold text-muted">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded-full bg-forest px-3 text-xs font-bold text-white shadow-xs tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-full border border-black/10 bg-white px-3 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition tabular-nums">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white px-3.5 py-2 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition">
                    <span>Berikutnya</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center gap-1.5 rounded-full border border-black/[0.08] bg-[#F7F7F4] px-3.5 py-2 text-xs font-semibold text-[#A3A198] cursor-not-allowed">
                    <span>Berikutnya</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
