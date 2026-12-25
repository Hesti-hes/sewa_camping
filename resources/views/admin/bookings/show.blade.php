@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->kode_booking . ' — Admin Camp Rent')

@section('content')
    @php
        $badgeClasses = [
            'dipesan' => 'bg-[#FEF3C7] text-[#92400E]',
            'diambil' => 'bg-[#DBEAFE] text-[#1E40AF]',
            'selesai' => 'bg-[#DCFCE7] text-[#166534]',
            'dibatalkan' => 'bg-[#FEE2E2] text-[#991B1B]',
        ];

        $statusLabels = [
            'diambil' => 'Diambil',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <a
                href="{{ route('admin.bookings.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white px-3.5 py-1.5 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar Booking</span>
            </a>
            <div class="mt-3 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold font-mono text-[#1F2937]">{{ $booking->kode_booking }}</h1>
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold capitalize {{ $badgeClasses[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $booking->status }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {{-- Kolom Kiri: Info Pelanggan & Daftar Barang --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Info Pelanggan --}}
            <div class="rounded-xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-[#1F2937] mb-4">Informasi Pelanggan &amp; Jadwal</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-[#6B7280]">Nama Pelanggan</p>
                        <p class="mt-0.5 font-semibold text-[#1F2937]">{{ $booking->nama_pelanggan }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#6B7280]">No. WhatsApp</p>
                        <p class="mt-0.5 font-semibold text-[#1F2937]">{{ $booking->no_whatsapp }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#6B7280]">Jenis Jaminan</p>
                        <p class="mt-0.5 font-semibold text-[#1F2937]">{{ $booking->jenis_jaminan }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#6B7280]">Tanggal Booking Dibuat</p>
                        <p class="mt-0.5 font-semibold text-[#1F2937]">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#6B7280]">Tanggal Ambil &ndash; Kembali</p>
                        <p class="mt-0.5 font-semibold text-[#1F2937]">
                            {{ $booking->tanggal_ambil->format('d/m/Y') }} &ndash; {{ $booking->tanggal_kembali->format('d/m/Y') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-[#6B7280]">Lama Sewa Dihitung</p>
                        <p class="mt-0.5 font-semibold text-[#1F2937]">
                            {{ rtrim(rtrim(number_format($booking->lama_sewa, 1, ',', ''), '0'), ',') }} hari
                        </p>
                    </div>
                </div>
            </div>

            {{-- Daftar Barang --}}
            <div class="overflow-hidden rounded-xl border border-[#E5E7EB] bg-white shadow-xs">
                <div class="border-b border-[#E5E7EB] px-6 py-4">
                    <h2 class="text-base font-bold text-[#1F2937]">Daftar Barang Disewa</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                        <thead class="bg-[#F8FAFC] text-left text-xs font-semibold uppercase tracking-wider text-[#6B7280]">
                            <tr>
                                <th class="px-6 py-3">Barang</th>
                                <th class="px-6 py-3 text-right">Harga / Hari</th>
                                <th class="px-6 py-3 text-center">Qty</th>
                                <th class="px-6 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB]">
                            @foreach ($booking->bookingItems as $bi)
                                <tr>
                                    <td class="px-6 py-3.5 font-semibold text-[#1F2937]">
                                        {{ $bi->item?->nama ?? '-' }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-[#4B5563]">
                                        Rp{{ number_format($bi->harga_saat_booking, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-3.5 text-center font-semibold text-[#1F2937]">
                                        {{ $bi->jumlah }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-semibold text-[#1F2937]">
                                        Rp{{ number_format($bi->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-[#F8FAFC]">
                            <tr>
                                <td colspan="3" class="px-6 py-3.5 font-bold text-[#1F2937]">Total Harga</td>
                                <td class="px-6 py-3.5 text-right text-base font-extrabold text-forest">
                                    Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Ubah Status Booking --}}
        <div class="rounded-xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-[#1F2937]">Status Booking</h2>

            @if ($booking->isFinalStatus())
                <div class="mt-4 rounded-xl border border-[#E5E7EB] bg-[#F8FAFC] p-4 text-sm text-[#4B5563]">
                    <p class="font-semibold text-[#1F2937]">Status bersifat final</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#6B7280]">
                        Booking ini berstatus <strong class="capitalize text-[#1F2937]">{{ $booking->status }}</strong>.
                        Status tidak dapat diubah lagi karena stok barang sudah dikembalikan.
                    </p>
                </div>
            @else
                <form
                    action="{{ route('admin.bookings.update-status', $booking) }}"
                    method="POST"
                    class="mt-4 space-y-4"
                    data-confirm-title="Simpan Perubahan Status?"
                    data-confirm-message="Yakin ingin memperbarui status booking {{ $booking->kode_booking }}?"
                    data-confirm-button="Ya, Simpan"
                    data-confirm-variant="primary"
                >
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Ubah ke Status</label>
                        <select
                            id="status"
                            name="status"
                            required
                            class="w-full rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
                        >
                            @foreach ($allowedStatuses as $nextStatus)
                                <option value="{{ $nextStatus }}">
                                    {{ $statusLabels[$nextStatus] ?? ucfirst($nextStatus) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-lg bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-dark transition"
                    >
                        Simpan Perubahan Status
                    </button>
                </form>

                <p class="mt-3.5 text-xs leading-relaxed text-[#6B7280]">
                    Status selesai dan dibatalkan bersifat final serta otomatis mengembalikan stok.
                </p>
            @endif
        </div>
    </div>
@endsection
