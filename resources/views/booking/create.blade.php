@extends('layouts.app')

@section('title', 'Form Booking — Camp Rent')

@section('content')
    @php
        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-black/[0.08] pb-5">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-forest">Langkah 2 dari 2</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-ink">Detail Pemesanan</h1>
            </div>
            <a
                href="{{ route('cart.index') }}"
                class="inline-flex items-center gap-1.5 self-start sm:self-auto rounded-full border border-black/10 bg-white px-4 py-2 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Keranjang</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Form Data Pelanggan --}}
            <div class="lg:col-span-7">
                <form action="{{ route('booking.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="space-y-4">
                        <h2 class="text-sm font-bold uppercase tracking-[0.12em] text-muted">Data Pemesan</h2>

                        <div>
                            <label for="nama_pelanggan" class="block text-sm font-semibold text-ink mb-1.5">Nama Lengkap</label>
                            <input
                                id="nama_pelanggan"
                                type="text"
                                name="nama_pelanggan"
                                value="{{ old('nama_pelanggan') }}"
                                required
                                placeholder="Sesuai kartu identitas (KTP/SIM/KTM)"
                                class="w-full rounded-xl border border-black/15 bg-white px-4 py-3 text-sm text-ink placeholder:text-[#9CA3AF] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                            >
                            @error('nama_pelanggan')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="no_whatsapp" class="block text-sm font-semibold text-ink mb-1.5">No. WhatsApp</label>
                                <input
                                    id="no_whatsapp"
                                    type="text"
                                    name="no_whatsapp"
                                    value="{{ old('no_whatsapp') }}"
                                    required
                                    placeholder="081234567890"
                                    class="w-full rounded-xl border border-black/15 bg-white px-4 py-3 text-sm text-ink placeholder:text-[#9CA3AF] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                                >
                                @error('no_whatsapp')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="jenis_jaminan" class="block text-sm font-semibold text-ink mb-1.5">Jenis Jaminan</label>
                                <select
                                    id="jenis_jaminan"
                                    name="jenis_jaminan"
                                    required
                                    class="w-full rounded-xl border border-black/15 bg-white px-4 py-3 text-sm text-ink focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                                >
                                    <option value="">Pilih kartu identitas</option>
                                    @foreach ($jenisJaminanOptions as $jaminan)
                                        <option value="{{ $jaminan }}" @selected(old('jenis_jaminan') === $jaminan)>
                                            {{ $jaminan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis_jaminan')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-black/[0.08] pt-6 space-y-4">
                        <h2 class="text-sm font-bold uppercase tracking-[0.12em] text-muted">Jadwal Sewa</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="tanggal_ambil" class="block text-sm font-semibold text-ink mb-1.5">Tanggal Ambil</label>
                                <input
                                    id="tanggal_ambil"
                                    type="date"
                                    name="tanggal_ambil"
                                    value="{{ old('tanggal_ambil', $today) }}"
                                    min="{{ $today }}"
                                    required
                                    class="w-full rounded-xl border border-black/15 bg-white px-4 py-3 text-sm text-ink focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                                >
                                @error('tanggal_ambil')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tanggal_kembali" class="block text-sm font-semibold text-ink mb-1.5">Tanggal Kembali</label>
                                <input
                                    id="tanggal_kembali"
                                    type="date"
                                    name="tanggal_kembali"
                                    value="{{ old('tanggal_kembali', $tomorrow) }}"
                                    min="{{ $today }}"
                                    required
                                    class="w-full rounded-xl border border-black/15 bg-white px-4 py-3 text-sm text-ink focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                                >
                                <p class="mt-1.5 text-xs text-muted">Maksimal 14 hari setelah tanggal ambil.</p>
                                @error('tanggal_kembali')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-warm-border bg-cream/70 p-4 text-xs leading-relaxed text-muted">
                        <strong class="text-ink">Informasi Pembayaran:</strong> Tidak ada pembayaran online. Anda akan menerima kode booking untuk ditunjukkan ke kasir saat mengambil barang (buka <strong class="text-ink">08.00–21.00</strong>).
                    </div>

                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-full bg-forest px-6 py-3.5 text-sm font-bold text-white hover:bg-forest-dark transition"
                    >
                        Simpan Booking &amp; Dapatkan Kode
                    </button>
                </form>
            </div>

            {{-- Ringkasan Booking --}}
            <aside class="lg:col-span-5 rounded-2xl border border-warm-border bg-cream/70 p-6">
                <h2 class="text-base font-extrabold text-ink">Ringkasan Pesanan</h2>

                <ul class="mt-4 divide-y divide-warm-border text-sm">
                    @foreach ($cartItems as $entry)
                        <li class="py-3 flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-ink">{{ $entry['item']->nama }}</p>
                                <p class="mt-0.5 text-xs text-muted tabular-nums">
                                    {{ $entry['jumlah'] }} &times; Rp{{ number_format($entry['item']->harga, 0, ',', '.') }}/hari
                                </p>
                            </div>
                            <span class="font-bold text-ink tabular-nums shrink-0">
                                Rp{{ number_format($entry['subtotal_per_hari'], 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4 space-y-2 border-t border-warm-border pt-4 text-sm">
                    <div class="flex justify-between text-muted">
                        <span>Subtotal / hari</span>
                        <span class="font-semibold text-ink tabular-nums">Rp{{ number_format($totalPerHari, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-muted">
                        <span>Lama sewa dihitung</span>
                        <span id="preview-lama-sewa" class="font-semibold text-ink tabular-nums">1 hari</span>
                    </div>
                </div>

                <div class="mt-4 flex items-baseline justify-between border-t border-warm-border pt-4">
                    <span class="text-sm font-bold text-ink">Estimasi Total Bayar</span>
                    <span id="preview-total-harga" class="text-2xl font-extrabold text-forest tabular-nums">
                        Rp{{ number_format($totalPerHari, 0, ',', '.') }}
                    </span>
                </div>

                <p class="mt-3 text-[11px] leading-relaxed text-muted">
                    Aturan toko: 1 hari hitungan = paket 2 hari 1 malam. Setiap tambahan 1 hari menambah +0,5 hari hitungan.
                </p>
            </aside>
        </div>
    </div>

    <script>
        (function () {
            const totalPerHari = {{ (int) $totalPerHari }};
            const inputAmbil = document.getElementById('tanggal_ambil');
            const inputKembali = document.getElementById('tanggal_kembali');
            const elLamaSewa = document.getElementById('preview-lama-sewa');
            const elTotal = document.getElementById('preview-total-harga');

            function updateEstimate() {
                if (!inputAmbil.value || !inputKembali.value) return;
                const d1 = new Date(inputAmbil.value + 'T00:00:00');
                const d2 = new Date(inputKembali.value + 'T00:00:00');
                const diffDays = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));

                if (diffDays < 0) {
                    elLamaSewa.textContent = '-';
                    elTotal.textContent = '-';
                    return;
                }

                const selisih = Math.max(diffDays, 1);
                const lamaSewa = 1 + (selisih - 1) * 0.5;
                const total = Math.round(totalPerHari * lamaSewa);

                elLamaSewa.textContent = lamaSewa.toString().replace('.', ',') + ' hari';
                elTotal.textContent = 'Rp' + total.toLocaleString('id-ID');
            }

            inputAmbil.addEventListener('change', function () {
                if (inputKembali.value && inputKembali.value < inputAmbil.value) {
                    inputKembali.value = inputAmbil.value;
                }
                inputKembali.min = inputAmbil.value;
                updateEstimate();
            });
            inputKembali.addEventListener('change', updateEstimate);
            updateEstimate();
        })();
    </script>
@endsection
