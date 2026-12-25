@extends('layouts.admin')

@section('title', 'Dashboard Admin — Camp Rent')

@section('content')
    @php
        $badgeClasses = [
            'dipesan' => 'bg-[#FEF3C7] text-[#92400E]',
            'diambil' => 'bg-[#DBEAFE] text-[#1E40AF]',
            'selesai' => 'bg-[#DCFCE7] text-[#166534]',
            'dibatalkan' => 'bg-[#FEE2E2] text-[#991B1B]',
        ];
    @endphp

    {{-- Header Dashboard --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-forest">Ringkasan Operasional</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-ink">Dashboard</h1>
        </div>
        <div class="grid grid-cols-2 sm:flex items-center gap-2.5">
            <a
                href="{{ route('admin.bookings.index') }}"
                class="rounded-full border border-black/10 bg-white px-4 py-2.5 text-center text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
            >
                Cek Kode Booking
            </a>
            <a
                href="{{ route('admin.items.create') }}"
                class="rounded-full bg-forest px-4 py-2.5 text-center text-xs font-semibold text-white hover:bg-forest-dark transition"
            >
                + Tambah Barang
            </a>
        </div>
    </div>

    {{-- 4 Kartu Statistik --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-5">
        <a href="{{ route('admin.bookings.index') }}" class="group rounded-2xl border border-black/[0.08] bg-white p-4 sm:p-5 hover:border-amber-accent/60 transition">
            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">Booking Aktif</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold tracking-tight text-amber-accent tabular-nums">{{ $activeBookings }}</p>
            <p class="mt-3 text-xs font-semibold text-ink group-hover:text-amber-accent transition">Dipesan &amp; diambil &rarr;</p>
        </a>

        <a href="{{ route('admin.bookings.index') }}" class="group rounded-2xl border border-black/[0.08] bg-white p-4 sm:p-5 hover:border-forest/60 transition">
            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">Total Booking</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold tracking-tight text-ink tabular-nums">{{ $totalBookings }}</p>
            <p class="mt-3 text-xs font-semibold text-muted group-hover:text-forest transition">Semua riwayat &rarr;</p>
        </a>

        <a href="{{ route('admin.items.index') }}" class="group rounded-2xl border border-black/[0.08] bg-white p-4 sm:p-5 hover:border-forest/60 transition">
            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">Total Barang</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold tracking-tight text-forest tabular-nums">{{ $totalItems }}</p>
            <p class="mt-3 text-xs font-semibold text-muted group-hover:text-forest transition">Kelola inventaris &rarr;</p>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="group rounded-2xl border border-black/[0.08] bg-white p-4 sm:p-5 hover:border-forest/60 transition">
            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">Total Kategori</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold tracking-tight text-forest tabular-nums">{{ $totalCategories }}</p>
            <p class="mt-3 text-xs font-semibold text-muted group-hover:text-forest transition">Kelola kategori &rarr;</p>
        </a>
    </div>

    {{-- 2 Panel Operasional Nyata --}}
    <div class="mt-6 grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        {{-- Panel Kiri: Booking Terbaru --}}
        <section class="xl:col-span-8 overflow-hidden rounded-2xl border border-black/[0.08] bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-black/[0.06] px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Booking Terbaru</h2>
                    <p class="text-xs text-muted">5 transaksi booking terakhir dari pelanggan.</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-forest hover:underline shrink-0">
                    Lihat semua &rarr;
                </a>
            </div>

            @if ($recentBookings->isEmpty())
                <div class="px-5 py-12 text-center text-sm text-muted">
                    Belum ada transaksi booking yang masuk.
                </div>
            @else
                <div class="divide-y divide-black/[0.06]">
                    @foreach ($recentBookings as $booking)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 hover:bg-[#FAFAF8] transition">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-sm font-bold text-forest">{{ $booking->kode_booking }}</span>
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize {{ $badgeClasses[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $booking->status }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-muted">
                                    <strong class="font-semibold text-ink">{{ $booking->nama_pelanggan }}</strong>
                                    &bull; {{ $booking->tanggal_ambil->format('d/m/Y') }} &ndash; {{ $booking->tanggal_kembali->format('d/m/Y') }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                                <span class="text-sm font-bold text-ink tabular-nums">
                                    Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                                </span>
                                <a
                                    href="{{ route('admin.bookings.show', $booking) }}"
                                    class="rounded-full border border-black/10 bg-white px-3.5 py-1.5 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
                                >
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Panel Kanan: Stok Menipis & Habis --}}
        <section class="xl:col-span-4 overflow-hidden rounded-2xl border border-black/[0.08] bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-black/[0.06] px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Perlu Perhatian Stok</h2>
                    <p class="text-xs text-muted">Barang dengan stok &le; 3 unit.</p>
                </div>
                <a href="{{ route('admin.items.index') }}" class="text-xs font-semibold text-forest hover:underline shrink-0">
                    Kelola &rarr;
                </a>
            </div>

            @if ($lowStockItems->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm font-semibold text-forest">Semua stok barang aman</p>
                    <p class="mt-1 text-xs text-muted">Tidak ada perlengkapan dengan stok menipis atau habis.</p>
                </div>
            @else
                <div class="divide-y divide-black/[0.06]">
                    @foreach ($lowStockItems as $item)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-[#FAFAF8] transition">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($item->foto)
                                    <img
                                        src="{{ asset('storage/' . $item->foto) }}"
                                        alt="{{ $item->nama }}"
                                        class="h-10 w-12 shrink-0 rounded-lg object-cover border border-black/[0.08]"
                                    >
                                @else
                                    <div class="flex h-10 w-12 shrink-0 items-center justify-center rounded-lg bg-sand text-muted">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-ink truncate">{{ $item->nama }}</p>
                                    <p class="text-[11px] text-muted">{{ $item->category?->nama ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @if ($item->stok === 0)
                                    <span class="inline-flex rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-[11px] font-semibold text-[#991B1B]">
                                        Habis
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#FEF3C7] px-2.5 py-0.5 text-[11px] font-semibold text-[#92400E] tabular-nums">
                                        Sisa {{ $item->stok }}
                                    </span>
                                @endif
                                <a
                                    href="{{ route('admin.items.edit', $item) }}"
                                    class="text-xs font-semibold text-forest hover:underline"
                                >
                                    Edit
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
