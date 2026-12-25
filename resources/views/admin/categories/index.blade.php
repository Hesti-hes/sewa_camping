@extends('layouts.admin')

@section('title', 'Kelola Kategori — Admin Camp Rent')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937]">Kelola Kategori</h1>
            <p class="mt-1 text-sm text-[#6B7280]">Daftar kategori perlengkapan camping.</p>
        </div>
        <a
            href="{{ route('admin.categories.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-dark transition"
        >
            + Tambah Kategori
        </a>
    </div>

    {{-- Pencarian --}}
    <form action="{{ route('admin.categories.index') }}" method="GET" class="mb-5 flex flex-col sm:flex-row sm:items-center gap-2.5">
        <div class="flex w-full sm:w-80 items-center gap-1.5">
            <input
                type="text"
                name="cari"
                value="{{ $cari }}"
                placeholder="Cari nama kategori..."
                class="min-w-0 flex-1 rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
            >
            <button
                type="submit"
                class="cursor-pointer rounded-lg bg-forest px-4 py-2 text-sm font-semibold text-white hover:bg-forest-dark transition shrink-0"
            >
                Cari
            </button>
        </div>
        @if ($cari !== '')
            <a
                href="{{ route('admin.categories.index') }}"
                class="self-start sm:self-auto rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2 text-sm font-medium text-[#6B7280] hover:text-[#1F2937] transition shrink-0"
            >
                Reset
            </a>
        @endif
    </form>

    {{-- Tampilan Kartu Mobile --}}
    <div class="space-y-3 md:hidden">
        @forelse ($categories as $category)
            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#E5E7EB] bg-white p-4 shadow-xs">
                <div class="min-w-0">
                    <p class="font-bold text-[#1F2937]">{{ $category->nama }}</p>
                    <p class="mt-0.5 text-xs text-[#6B7280]">{{ $category->items_count }} barang</p>
                </div>
                <div class="inline-flex items-center gap-2 shrink-0">
                    <a
                        href="{{ route('admin.categories.edit', $category) }}"
                        class="rounded-lg border border-[#D1D5DB] bg-white px-3 py-1.5 text-xs font-semibold text-[#1F2937] hover:border-forest hover:text-forest transition"
                    >
                        Edit
                    </a>
                    <form
                        action="{{ route('admin.categories.destroy', $category) }}"
                        method="POST"
                        data-confirm-title="Hapus Kategori?"
                        data-confirm-message="Yakin ingin menghapus kategori {{ $category->nama }}?"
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
        @empty
            <div class="rounded-xl border border-[#E5E7EB] bg-white px-5 py-10 text-center text-sm text-[#6B7280]">
                Belum ada kategori yang ditemukan.
            </div>
        @endforelse
    </div>

    {{-- Tampilan Tabel Desktop --}}
    <div class="hidden md:block overflow-hidden rounded-xl border border-[#E5E7EB] bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                <thead class="bg-[#F8FAFC] text-left text-xs font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3.5">Nama Kategori</th>
                        <th class="px-5 py-3.5 w-40">Jumlah Barang</th>
                        <th class="px-5 py-3.5 w-44 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB]">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="px-5 py-3.5 font-semibold text-[#1F2937]">
                                {{ $category->nama }}
                            </td>
                            <td class="px-5 py-3.5 text-[#6B7280]">
                                {{ $category->items_count }} barang
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.categories.edit', $category) }}"
                                        class="rounded-lg border border-[#D1D5DB] bg-white px-3 py-1.5 text-xs font-semibold text-[#1F2937] hover:border-forest hover:text-forest transition"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        data-confirm-title="Hapus Kategori?"
                                        data-confirm-message="Yakin ingin menghapus kategori {{ $category->nama }}?"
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
                            <td colspan="3" class="px-5 py-10 text-center text-[#6B7280]">
                                Belum ada kategori yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $categories->links() }}
    </div>
@endsection
