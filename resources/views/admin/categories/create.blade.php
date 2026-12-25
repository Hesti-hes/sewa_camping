@extends('layouts.admin')

@section('title', 'Tambah Kategori — Admin Camp Rent')

@section('content')
    <div class="mb-6">
        <a
            href="{{ route('admin.categories.index') }}"
            class="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white px-3.5 py-1.5 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
        >
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali ke Daftar Kategori</span>
        </a>
        <h1 class="mt-3 text-2xl font-bold text-[#1F2937]">Tambah Kategori</h1>
    </div>

    <div class="max-w-xl rounded-xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Nama Kategori</label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    value="{{ old('nama') }}"
                    required
                    autofocus
                    placeholder="Contoh: Tenda, Tas, Alat Masak"
                    class="w-full rounded-lg border border-[#D1D5DB] px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
                >
                @error('nama')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="cursor-pointer rounded-lg bg-forest px-5 py-2.5 text-sm font-semibold text-white hover:bg-forest-dark transition"
                >
                    Simpan Kategori
                </button>
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="rounded-lg border border-[#D1D5DB] bg-white px-4 py-2.5 text-sm font-medium text-[#6B7280] hover:text-[#1F2937] transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
