@extends('layouts.app')

@section('title', 'Camp Rent — Katalog Sewa Alat Camping')

@section('content')
    {{-- Hero Editorial dengan Foto Outdoor Lokal --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6">
        <div class="relative overflow-hidden rounded-2xl sm:rounded-[24px] bg-forest-dark min-h-[300px] sm:min-h-[450px] flex items-end">
            <img
                src="{{ asset('images/hero-camping.jpg') }}"
                alt="Suasana berkemah di hutan pinus"
                class="absolute inset-0 h-full w-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-[#0D1A14]/90 via-[#0D1A14]/45 to-[#0D1A14]/15"></div>

            <div class="relative z-10 w-full p-5 sm:p-12 lg:p-14">
                <div class="max-w-2xl">
                    <p class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.18em] text-white/80">
                        Katalog Online &bull; Booking Tanpa Antre Chat
                    </p>
                    <h1 class="mt-2 sm:mt-3 text-2xl sm:text-5xl font-extrabold tracking-[-0.03em] text-white leading-[1.15] sm:leading-[1.1]">
                        Perlengkapan Siap Jalan untuk Perjalanan Berikutnya.
                    </h1>
                    <p class="mt-3 sm:mt-4 max-w-lg text-xs sm:text-base text-white/85 leading-relaxed">
                        Cek ketersediaan stok secara langsung, pesan alat dari katalog, lalu tunjukkan kode booking ke kasir saat pengambilan.
                    </p>
                    <div class="mt-5 sm:mt-7 flex flex-wrap items-center gap-2.5 sm:gap-3">
                        <a
                            href="#katalog"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 sm:px-6 sm:py-3 text-xs sm:text-sm font-bold text-ink hover:bg-cream transition"
                        >
                            <span>Jelajahi Katalog</span>
                            <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                            </svg>
                        </a>
                        <a
                            href="{{ route('cart.index') }}"
                            class="inline-flex items-center rounded-full border border-white/30 bg-white/10 px-4 py-2.5 sm:px-5 sm:py-3 text-xs sm:text-sm font-semibold text-white backdrop-blur-xs hover:bg-white/20 transition"
                        >
                            Lihat Keranjang
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Strip Info Minimalis 1 Baris (Sesuai PRD) --}}
        <div class="mt-5 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-warm-border rounded-2xl border border-warm-border bg-cream/65 px-2 py-2">
            <div class="flex items-center gap-3 px-4 py-3">
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-forest border border-warm-border">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                    </svg>
                </span>
                <div class="text-xs">
                    <p class="font-bold text-ink">Jaminan Identitas Asli</p>
                    <p class="text-muted">KTP, SIM, KTM, atau Kartu Pelajar</p>
                </div>
            </div>
            <div class="flex items-center gap-3 px-4 py-3">
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-forest border border-warm-border">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </span>
                <div class="text-xs">
                    <p class="font-bold text-ink">Bayar di Toko</p>
                    <p class="text-muted">Dibayar langsung saat pengambilan barang</p>
                </div>
            </div>
            <div class="flex items-center gap-3 px-4 py-3">
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-forest border border-warm-border">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div class="text-xs">
                    <p class="font-bold text-ink">Buka Setiap Hari</p>
                    <p class="text-muted">Jam operasional 08.00 – 21.00</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Perlengkapan --}}
    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-black/[0.07] pb-5">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-forest">Katalog Sewa</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-[-0.02em] text-ink">
                    Perlengkapan Camping
                </h2>
            </div>

            <div class="flex items-center gap-3 text-sm text-muted">
                <span>
                    <strong class="font-semibold text-ink tabular-nums">{{ $items->total() }}</strong> perlengkapan
                    @if ($activeCategory)
                        di kategori <strong class="text-ink">{{ $activeCategory->nama }}</strong>
                    @endif
                    @if ($cari !== '')
                        untuk &ldquo;<strong class="text-ink">{{ $cari }}</strong>&rdquo;
                    @endif
                </span>
                @if ($cari !== '' || $kategori !== null)
                    <a
                        href="{{ route('home') }}#katalog"
                        class="rounded-full border border-black/10 px-3 py-1 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </div>

        {{-- Filter Kategori: Swipe Horizontal 1 Baris di Mobile, Wrap Rapi di Desktop --}}
        <div
            id="category-pills-bar"
            class="mt-5 mb-6 sm:mt-6 sm:mb-8 -mx-4 px-4 sm:mx-0 sm:px-0 flex flex-nowrap sm:flex-wrap items-center gap-2 overflow-x-auto no-scrollbar py-1"
        >
            <a
                href="{{ route('home') }}#katalog"
                @if ($kategori === null && $cari === '') data-active-pill @endif
                class="shrink-0 whitespace-nowrap rounded-full px-4 py-2 text-xs font-semibold transition {{ $kategori === null && $cari === '' ? 'bg-forest text-white shadow-xs' : 'bg-[#F4F3EE] text-ink hover:bg-warm-border' }}"
            >
                Semua
            </a>
            @foreach ($categories as $cat)
                <a
                    href="{{ route('home', ['kategori' => $cat->id]) }}#katalog"
                    @if ($kategori === $cat->id) data-active-pill @endif
                    class="shrink-0 whitespace-nowrap rounded-full px-4 py-2 text-xs font-semibold transition {{ $kategori === $cat->id ? 'bg-forest text-white shadow-xs' : 'bg-[#F4F3EE] text-ink hover:bg-warm-border' }}"
                >
                    {{ $cat->nama }}
                </a>
            @endforeach
        </div>

        {{-- Grid Produk Minimalis (2 Kolom Rapi di HP, 4 Kolom di Desktop) --}}
        @if ($items->isEmpty())
            <div class="rounded-2xl border border-warm-border bg-cream/50 px-6 py-16 text-center">
                <p class="text-base font-bold text-ink">Barang tidak ditemukan</p>
                <p class="mt-1 text-sm text-muted">Coba kata kunci pencarian lain atau pilih kategori berbeda.</p>
                <a
                    href="{{ route('home') }}#katalog"
                    class="mt-5 inline-flex rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white hover:bg-forest-dark transition"
                >
                    Lihat Semua Perlengkapan
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3.5 gap-y-7 sm:gap-x-6 sm:gap-y-10">
                @foreach ($items as $item)
                    <article class="group flex flex-col">
                        {{-- Frame Foto Studio 4:3 --}}
                        <a
                            href="{{ route('items.show', $item) }}"
                            class="relative block aspect-[4/3] w-full overflow-hidden rounded-xl sm:rounded-2xl bg-sand"
                        >
                            @if ($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="{{ $item->nama }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-[1.04] {{ $item->stok === 0 ? 'opacity-60 grayscale' : '' }}"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center text-[#A3A198]">
                                    <svg class="h-10 w-10 sm:h-11 sm:w-11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                                    </svg>
                                </div>
                            @endif

                            {{-- Hanya tampilkan label jika stok habis atau menipis --}}
                            @if ($item->stok === 0)
                                <span class="absolute top-2 left-2 sm:top-3 sm:left-3 rounded-full bg-ink/85 px-2.5 py-0.5 sm:px-3 sm:py-1 text-[10px] sm:text-[11px] font-semibold tracking-wide text-white">
                                    Habis
                                </span>
                            @elseif ($item->stok <= 3)
                                <span class="absolute top-2 left-2 sm:top-3 sm:left-3 rounded-full bg-white/90 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[10px] sm:text-[11px] font-semibold text-amber-accent shadow-xs backdrop-blur-xs">
                                    Sisa {{ $item->stok }}
                                </span>
                            @endif
                        </a>

                        {{-- Info Produk Bersih --}}
                        <div class="mt-2.5 sm:mt-3.5 flex flex-1 flex-col">
                            <div class="flex items-center justify-between gap-1.5 text-[10px] sm:text-[11px] font-semibold text-muted">
                                <span class="uppercase tracking-[0.06em] truncate">{{ $item->category?->nama ?? '-' }}</span>
                                @if ($item->stok > 0)
                                    <span class="tabular-nums shrink-0">Stok {{ $item->stok }}</span>
                                @endif
                            </div>

                            <a
                                href="{{ route('items.show', $item) }}"
                                class="mt-1 sm:mt-1.5 text-[13px] sm:text-[15px] font-bold leading-snug text-ink group-hover:text-forest transition line-clamp-2"
                            >
                                {{ $item->nama }}
                            </a>

                            <div class="mt-auto pt-3 sm:pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-2">
                                <div class="leading-none">
                                    <span class="text-sm sm:text-base font-extrabold text-ink tabular-nums">
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] sm:text-xs font-medium text-muted">/hari</span>
                                </div>

                                @if ($item->stok > 0)
                                    <form action="{{ route('cart.add', $item) }}" method="POST" data-ajax-cart class="w-full sm:w-auto">
                                        @csrf
                                        <input type="hidden" name="jumlah" value="1">
                                        <button
                                            type="submit"
                                            class="w-full sm:w-auto cursor-pointer rounded-full bg-forest px-3 py-2 sm:px-3.5 text-[11px] sm:text-xs font-semibold text-white hover:bg-forest-dark transition"
                                        >
                                            + Keranjang
                                        </button>
                                    </form>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="w-full sm:w-auto cursor-not-allowed rounded-full bg-[#F1F1EE] px-3 py-2 sm:px-3.5 text-[11px] sm:text-xs font-semibold text-[#9CA3AF]"
                                    >
                                        Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 sm:mt-12">
                {{ $items->links() }}
            </div>
        @endif
    </section>

    <script>
        (function () {
            const activePill = document.querySelector('#category-pills-bar [data-active-pill]');
            if (activePill && window.innerWidth < 640) {
                activePill.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'instant' });
            }
        })();
    </script>
@endsection
