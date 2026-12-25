@extends('layouts.admin')

@section('title', 'Kelola Barang — Admin Camp Rent')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937]">Kelola Barang</h1>
            <p class="mt-1 text-sm text-[#6B7280]">Daftar perlengkapan camping, harga sewa per hari, stok, dan foto.</p>
        </div>
        <a
            href="{{ route('admin.items.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-dark transition"
        >
            + Tambah Barang
        </a>
    </div>

    {{-- Pencarian & Filter Kategori --}}
    <form action="{{ route('admin.items.index') }}" method="GET" class="mb-5 flex flex-col sm:flex-row flex-wrap sm:items-center gap-2.5">
        <div class="flex w-full sm:w-80 items-center gap-1.5">
            <input
                type="text"
                name="cari"
                value="{{ $cari }}"
                placeholder="Cari nama barang..."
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
                name="category_id"
                onchange="this.form.submit()"
                class="flex-1 sm:flex-none sm:w-52 rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
            >
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>
            @if ($cari !== '' || $categoryId)
                <a
                    href="{{ route('admin.items.index') }}"
                    class="rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2 text-sm font-medium text-[#6B7280] hover:text-[#1F2937] transition shrink-0"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Tampilan Kartu Mobile --}}
    <div class="space-y-3 md:hidden">
        @forelse ($items as $item)
            <div class="rounded-xl border border-[#E5E7EB] bg-white p-4 shadow-xs">
                <div class="flex items-start gap-3.5">
                    @if ($item->foto)
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="{{ $item->nama }}"
                            class="h-16 w-20 shrink-0 rounded-lg object-cover border border-[#E5E7EB]"
                        >
                    @else
                        <div class="flex h-16 w-20 shrink-0 items-center justify-center rounded-lg border border-[#E5E7EB] bg-[#F5F1E8] text-[#6B7280]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                            </svg>
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                            <span class="inline-flex rounded-full bg-[#F5F1E8] px-2 py-0.5 text-[11px] font-semibold text-forest">
                                {{ $item->category?->nama ?? '-' }}
                            </span>
                            @if ($item->stok > 0)
                                <span class="inline-flex rounded-full bg-[#DCFCE7] px-2 py-0.5 text-[11px] font-semibold text-[#166534]">
                                    {{ $item->stok }} unit
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-[#FEE2E2] px-2 py-0.5 text-[11px] font-semibold text-[#991B1B]">
                                    Habis
                                </span>
                            @endif
                        </div>
                        <p class="text-sm font-bold text-[#1F2937] leading-snug">{{ $item->nama }}</p>
                    </div>
                </div>

                <div class="mt-3.5 flex items-center justify-between border-t border-[#F1F5F9] pt-3">
                    <p class="text-sm font-extrabold text-[#1F2937] tabular-nums">
                        Rp{{ number_format($item->harga, 0, ',', '.') }}<span class="text-xs font-normal text-[#6B7280]">/hari</span>
                    </p>
                    <div class="inline-flex items-center gap-2">
                        <a
                            href="{{ route('admin.items.edit', $item) }}"
                            class="rounded-lg border border-[#D1D5DB] bg-white px-3 py-1.5 text-xs font-semibold text-[#1F2937] hover:border-forest hover:text-forest transition"
                        >
                            Edit
                        </a>
                        <form
                            action="{{ route('admin.items.destroy', $item) }}"
                            method="POST"
                            data-confirm-title="Hapus Barang?"
                            data-confirm-message="Yakin ingin menghapus barang {{ $item->nama }}?"
                            data-confirm-button="Ya, Hapus"
                            data-confirm-variant="danger"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="cursor-pointer rounded-lg border border-red-200 bg-[#FEE2E2] px-3 py-1.5 text-xs font-semibold text-[#991B1B] hover:bg-red-200 transition"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-[#E5E7EB] bg-white px-5 py-10 text-center text-sm text-[#6B7280]">
                Belum ada barang yang ditemukan.
            </div>
        @endforelse
    </div>

    {{-- Tampilan Tabel Desktop --}}
    <div class="hidden md:block overflow-hidden rounded-xl border border-[#E5E7EB] bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                <thead class="bg-[#F8FAFC] text-left text-xs font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3.5 w-20">Foto</th>
                        <th class="px-5 py-3.5">Nama Barang</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga / Hari</th>
                        <th class="px-5 py-3.5 w-28">Stok</th>
                        <th class="px-5 py-3.5 w-44 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB]">
                    @forelse ($items as $item)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-5 py-3">
                                @if ($item->foto)
                                    <img
                                        src="{{ asset('storage/' . $item->foto) }}"
                                        alt="{{ $item->nama }}"
                                        class="h-12 w-16 rounded-lg object-cover border border-[#E5E7EB]"
                                    >
                                @else
                                    <div class="flex h-12 w-16 items-center justify-center rounded-lg border border-[#E5E7EB] bg-[#F5F1E8] text-[#6B7280]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3 font-semibold text-[#1F2937]">
                                {{ $item->nama }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex rounded-full bg-[#F5F1E8] px-2.5 py-0.5 text-xs font-semibold text-forest">
                                    {{ $item->category?->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 font-semibold text-[#1F2937] tabular-nums">
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3">
                                @if ($item->stok > 0)
                                    <span class="inline-flex rounded-full bg-[#DCFCE7] px-2.5 py-0.5 text-xs font-semibold text-[#166534]">
                                        {{ $item->stok }} unit
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-xs font-semibold text-[#991B1B]">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.items.edit', $item) }}"
                                        class="rounded-lg border border-[#D1D5DB] bg-white px-3 py-1.5 text-xs font-semibold text-[#1F2937] hover:border-forest hover:text-forest transition"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route('admin.items.destroy', $item) }}"
                                        method="POST"
                                        data-confirm-title="Hapus Barang?"
                                        data-confirm-message="Yakin ingin menghapus barang {{ $item->nama }}?"
                                        data-confirm-button="Ya, Hapus"
                                        data-confirm-variant="danger"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-lg border border-red-200 bg-[#FEE2E2] px-3 py-1.5 text-xs font-semibold text-[#991B1B] hover:bg-red-200 transition"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-[#6B7280]">
                                Belum ada barang yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $items->links() }}
    </div>
@endsection
