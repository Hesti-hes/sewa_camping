@extends('layouts.admin')

@section('title', 'Daftar Booking — Admin Camp Rent')

@section('content')
    @php
        $badgeClasses = [
            'dipesan' => 'bg-[#FEF3C7] text-[#92400E]',
            'diambil' => 'bg-[#DBEAFE] text-[#1E40AF]',
            'selesai' => 'bg-[#DCFCE7] text-[#166534]',
            'dibatalkan' => 'bg-[#FEE2E2] text-[#991B1B]',
        ];
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#1F2937]">Daftar Booking</h1>
        <p class="mt-1 text-sm text-[#6B7280]">Cari kode booking pelanggan, periksa detail sewa, dan perbarui status pengambilan/pengembalian.</p>
    </div>

    {{-- Pencarian Kode Booking & Filter Status --}}
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="mb-5 flex flex-col sm:flex-row flex-wrap sm:items-center gap-2.5">
        <div class="flex w-full sm:w-96 items-center gap-1.5">
            <input
                type="text"
                name="kode"
                value="{{ $kode }}"
                placeholder="Cari kode booking (CMP-...) atau nama..."
                class="min-w-0 flex-1 rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
            >
            <button
                type="submit"
                class="cursor-pointer rounded-lg bg-forest px-4 py-2 text-sm font-semibold text-white hover:bg-forest-dark transition shrink-0"
            >
                Cari
            </button>
        </div>
        <div class="flex items-center gap-2">
            <select
                name="status"
                onchange="this.form.submit()"
                class="flex-1 sm:flex-none sm:w-44 rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
            >
                <option value="">Semua Status</option>
                <option value="dipesan" @selected($status === 'dipesan')>Dipesan</option>
                <option value="diambil" @selected($status === 'diambil')>Diambil</option>
                <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
            </select>
            @if ($kode !== '' || $status !== '')
                <a
                    href="{{ route('admin.bookings.index') }}"
                    class="rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2 text-sm font-medium text-[#6B7280] hover:text-[#1F2937] transition shrink-0"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Tampilan Kartu Mobile --}}
    <div class="space-y-3 md:hidden">
        @forelse ($bookings as $booking)
            <div class="rounded-xl border border-[#E5E7EB] bg-white p-4 shadow-xs">
                <div class="flex items-start justify-between gap-2">
                    <p class="font-mono text-sm font-bold text-forest">{{ $booking->kode_booking }}</p>
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize {{ $badgeClasses[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ $booking->status }}
                    </span>
                </div>

                <div class="mt-2.5 space-y-1 text-xs text-[#6B7280]">
                    <p class="text-sm font-semibold text-[#1F2937]">{{ $booking->nama_pelanggan }}</p>
                    <p>{{ $booking->no_whatsapp }} &bull; Jaminan {{ $booking->jenis_jaminan }}</p>
                    <p>
                        {{ $booking->tanggal_ambil->format('d/m/Y') }} &ndash; {{ $booking->tanggal_kembali->format('d/m/Y') }}
                        ({{ rtrim(rtrim(number_format($booking->lama_sewa, 1, ',', ''), '0'), ',') }} hari)
                    </p>
                </div>

                <div class="mt-3.5 flex items-center justify-between border-t border-[#F1F5F9] pt-3">
                    <p class="text-sm font-extrabold text-[#1F2937] tabular-nums">
                        Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                    </p>
                    <a
                        href="{{ route('admin.bookings.show', $booking) }}"
                        class="inline-flex rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#1F2937] hover:border-forest hover:text-forest transition"
                    >
                        Detail &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-[#E5E7EB] bg-white px-5 py-10 text-center text-sm text-[#6B7280]">
                Belum ada data booking yang ditemukan.
            </div>
        @endforelse
    </div>

    {{-- Tampilan Tabel Desktop --}}
    <div class="hidden md:block overflow-hidden rounded-xl border border-[#E5E7EB] bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                <thead class="bg-[#F8FAFC] text-left text-xs font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3.5">Kode Booking</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Tanggal Sewa</th>
                        <th class="px-5 py-3.5">Total</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB]">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-5 py-3.5 font-mono font-bold text-forest">
                                {{ $booking->kode_booking }}
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#1F2937]">{{ $booking->nama_pelanggan }}</p>
                                <p class="text-xs text-[#6B7280]">{{ $booking->no_whatsapp }} &bull; {{ $booking->jenis_jaminan }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-[#4B5563]">
                                <p>{{ $booking->tanggal_ambil->format('d/m/Y') }} &ndash; {{ $booking->tanggal_kembali->format('d/m/Y') }}</p>
                                <p class="text-xs text-[#6B7280]">
                                    {{ rtrim(rtrim(number_format($booking->lama_sewa, 1, ',', ''), '0'), ',') }} hari hitungan
                                </p>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-[#1F2937] tabular-nums">
                                Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold capitalize {{ $badgeClasses[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a
                                    href="{{ route('admin.bookings.show', $booking) }}"
                                    class="inline-flex rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#1F2937] hover:border-forest hover:text-forest transition"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-[#6B7280]">
                                Belum ada data booking yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $bookings->links() }}
    </div>
@endsection
