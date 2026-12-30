@extends('layouts.app')

@section('title', $item->nama . ' — Camp Rent')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs font-medium text-muted">
            <a href="{{ route('home') }}" class="hover:text-forest transition">Katalog</a>
            <span>/</span>
            @if ($item->category)
                <a href="{{ route('home', ['kategori' => $item->category_id]) }}#katalog" class="hover:text-forest transition">
                    {{ $item->category->nama }}
                </a>
                <span>/</span>
            @endif
            <span class="text-ink font-semibold">{{ $item->nama }}</span>
        </nav>

        {{-- Detail Produk Editorial 2 Kolom --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            {{-- Foto Studio Besar --}}
            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-[24px] bg-sand aspect-[4/3]">
                    @if ($item->foto)
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="{{ $item->nama }}"
                            class="h-full w-full object-cover {{ $item->stok === 0 ? 'opacity-65 grayscale' : '' }}"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center text-[#A3A198]">
                            <svg class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Panel Informasi & Aksi --}}
            <div class="lg:col-span-5 flex flex-col">
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-forest">
                    {{ $item->category?->nama ?? 'Perlengkapan Camping' }}
                </p>

                <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-ink leading-tight">
                    {{ $item->nama }}
                </h1>

                <div class="mt-5 flex items-baseline gap-2 border-b border-black/[0.08] pb-6">
                    <span class="text-3xl font-extrabold text-ink tabular-nums">
                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                    </span>
                    <span class="text-sm text-muted">/ hari</span>
                </div>

                {{-- Status Stok --}}
                <div class="mt-5 flex items-center gap-2 text-sm">
                    @if ($item->stok > 0)
                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-600"></span>
                        <span class="font-semibold text-ink">Tersedia</span>
                        <span class="text-muted">&bull; {{ $item->stok }} unit siap sewa</span>
                    @else
                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-red-600"></span>
                        <span class="font-semibold text-red-700">Stok Habis</span>
                    @endif
                </div>

                {{-- Deskripsi --}}
                <div class="mt-6">
                    <h2 class="text-xs font-bold uppercase tracking-[0.12em] text-muted">Deskripsi Perlengkapan</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#3E4641]">
                        {{ $item->deskripsi ?: 'Perlengkapan camping terawat dan siap digunakan untuk kegiatan alam terbuka.' }}
                    </p>
                </div>

                {{-- Form Tambah ke Keranjang --}}
                <div class="mt-8">
                    @if ($item->stok > 0)
                        <form action="{{ route('cart.add', $item) }}" method="POST" data-ajax-cart class="flex items-end gap-3">
                            @csrf
                            <div class="w-24 shrink-0">
                                <label for="jumlah" class="block text-xs font-semibold text-muted mb-1.5">Jumlah</label>
                                <input
                                    id="jumlah"
                                    type="number"
                                    name="jumlah"
                                    value="{{ old('jumlah', 1) }}"
                                    min="1"
                                    max="{{ $item->stok }}"
                                    required
                                    class="w-full rounded-full border border-black/15 bg-white px-4 py-3 text-center text-sm font-bold text-ink tabular-nums focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15"
                                >
                            </div>
                            <button
                                type="submit"
                                class="flex-1 cursor-pointer rounded-full bg-forest px-6 py-3.5 text-sm font-bold text-white hover:bg-forest-dark transition"
                            >
                                + Tambah ke Keranjang
                            </button>
                        </form>
                        @error('jumlah')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @else
                        <button
                            type="button"
                            disabled
                            class="w-full cursor-not-allowed rounded-full bg-[#F1F1EE] px-6 py-3.5 text-sm font-semibold text-[#9CA3AF]"
                        >
                            Stok Habis
                        </button>
                    @endif
                </div>

                {{-- Info Ringkas Aturan Toko --}}
                <div class="mt-8 rounded-2xl bg-cream/75 border border-warm-border p-4 space-y-2 text-xs text-muted">
                    <p><strong class="text-ink">Hitungan sewa:</strong> Per hari berdasarkan selisih tanggal ambil dan kembali (minimal 1 hari), tanpa hitungan jam.</p>
                    <p><strong class="text-ink">Pembayaran:</strong> Langsung di kasir toko (jam buka 08.00–21.00) dengan membawa kode booking &amp; jaminan asli.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
