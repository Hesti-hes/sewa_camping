@extends('layouts.app')

@section('title', 'Booking Berhasil — ' . $booking->kode_booking)

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <div class="overflow-hidden rounded-[24px] border border-warm-border bg-white shadow-xs">
            {{-- Header Konfirmasi --}}
            <div class="bg-forest px-6 py-8 sm:px-8 text-center text-white">
                <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-white/15 text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <h1 class="mt-4 text-2xl font-extrabold tracking-[-0.02em]">Booking Berhasil Disimpan</h1>
                <p class="mt-2 text-sm text-white/85 max-w-md mx-auto">
                    Tunjukkan kode ini ke kasir. Pembayaran dilakukan di toko saat pengambilan barang.
                </p>
            </div>

            <div class="p-6 sm:p-8">
                {{-- Kotak Kode Booking --}}
                <div class="rounded-2xl border border-warm-border bg-cream/75 p-6 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-muted">Kode Booking</p>
                    <p id="kode-booking-text" class="mt-2 font-mono text-2xl sm:text-3xl font-extrabold tracking-wider text-forest">
                        {{ $booking->kode_booking }}
                    </p>
                    <button
                        type="button"
                        id="btn-copy-kode"
                        class="mt-4 inline-flex cursor-pointer items-center gap-2 rounded-full bg-forest px-5 py-2 text-xs font-bold text-white hover:bg-forest-dark transition"
                    >
                        Salin Kode Booking
                    </button>
                    <p class="mt-3 text-xs text-muted">
                        Jam operasional toko: <strong class="text-ink">08.00 – 21.00</strong>
                    </p>
                </div>

                {{-- Detail Pelanggan --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 border-b border-black/[0.08] pb-6 text-sm">
                    <div>
                        <p class="text-xs text-muted">Nama Pelanggan</p>
                        <p class="mt-0.5 font-bold text-ink">{{ $booking->nama_pelanggan }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted">No. WhatsApp</p>
                        <p class="mt-0.5 font-bold text-ink tabular-nums">{{ $booking->no_whatsapp }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Jenis Jaminan</p>
                        <p class="mt-0.5 font-bold text-ink">{{ $booking->jenis_jaminan }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Jadwal Sewa</p>
                        <p class="mt-0.5 font-bold text-ink tabular-nums">
                            {{ $booking->tanggal_ambil->format('d/m/Y') }} &ndash; {{ $booking->tanggal_kembali->format('d/m/Y') }}
                            <span class="font-medium text-muted">({{ rtrim(rtrim(number_format($booking->lama_sewa, 1, ',', ''), '0'), ',') }} hari)</span>
                        </p>
                    </div>
                </div>

                {{-- Rincian Barang --}}
                <div class="mt-6">
                    <h2 class="text-xs font-bold uppercase tracking-[0.12em] text-muted mb-3">Rincian Perlengkapan</h2>
                    <div class="divide-y divide-black/[0.06] text-sm">
                        @foreach ($booking->bookingItems as $bi)
                            <div class="py-3 flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-ink">{{ $bi->item?->nama ?? '-' }}</p>
                                    <p class="text-xs text-muted tabular-nums">
                                        {{ $bi->jumlah }} unit &times; Rp{{ number_format($bi->harga_saat_booking, 0, ',', '.') }}/hari
                                    </p>
                                </div>
                                <span class="font-bold text-ink tabular-nums shrink-0">
                                    Rp{{ number_format($bi->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex items-baseline justify-between border-t border-black/[0.1] pt-4">
                        <span class="text-sm font-bold text-ink">Total Bayar di Toko</span>
                        <span class="text-2xl font-extrabold text-forest tabular-nums">
                            Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-black/15 bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:border-forest hover:text-forest transition"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        <span>Kembali ke Katalog</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('btn-copy-kode');
            const kode = document.getElementById('kode-booking-text').textContent.trim();

            btn.addEventListener('click', async function () {
                try {
                    await navigator.clipboard.writeText(kode);
                    const original = btn.textContent;
                    btn.textContent = 'Kode Tersalin!';
                    setTimeout(() => { btn.textContent = original; }, 2000);
                } catch (e) {
                    prompt('Salin kode booking berikut:', kode);
                }
            });
        })();
    </script>
@endsection
