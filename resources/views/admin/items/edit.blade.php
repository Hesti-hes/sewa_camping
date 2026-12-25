@extends('layouts.admin')

@section('title', 'Edit Barang — Admin Camp Rent')

@section('content')
    <div class="mb-6">
        <a
            href="{{ route('admin.items.index') }}"
            class="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white px-3.5 py-1.5 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
        >
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali ke Daftar Barang</span>
        </a>
        <h1 class="mt-3 text-2xl font-bold text-[#1F2937]">Edit Barang</h1>
    </div>

    <div class="max-w-2xl rounded-xl border border-[#E5E7EB] bg-white p-6 shadow-xs">
        <form action="{{ route('admin.items.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="category_id" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
                >
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Nama Barang</label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    value="{{ old('nama', $item->nama) }}"
                    required
                    class="w-full rounded-lg border border-[#D1D5DB] px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
                >
                @error('nama')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="harga" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Harga per Hari (Rp)</label>
                    <input
                        id="harga"
                        type="number"
                        name="harga"
                        value="{{ old('harga', $item->harga) }}"
                        min="0"
                        required
                        class="w-full rounded-lg border border-[#D1D5DB] px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
                    >
                    @error('harga')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stok" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Stok Tersedia</label>
                    <input
                        id="stok"
                        type="number"
                        name="stok"
                        value="{{ old('stok', $item->stok) }}"
                        min="0"
                        required
                        class="w-full rounded-lg border border-[#D1D5DB] px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
                    >
                    @error('stok')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Deskripsi</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="4"
                    class="w-full rounded-lg border border-[#D1D5DB] px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20"
                >{{ old('deskripsi', $item->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="foto" class="block text-sm font-semibold text-[#1F2937] mb-1.5">Foto Barang</label>
                @if ($item->foto)
                    <div class="mb-3">
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="{{ $item->nama }}"
                            class="h-28 w-36 rounded-lg object-cover border border-[#E5E7EB]"
                        >
                        <p class="mt-1 text-xs text-[#6B7280]">Foto saat ini. Unggah file baru jika ingin mengganti.</p>
                    </div>
                @endif
                <input
                    id="foto"
                    type="file"
                    name="foto"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-[#6B7280] file:mr-4 file:rounded-lg file:border-0 file:bg-[#F5F1E8] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-forest hover:file:bg-[#E6E0D4]"
                >
                <p class="mt-1 text-xs text-[#6B7280]">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @error('foto')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="cursor-pointer rounded-lg bg-forest px-5 py-2.5 text-sm font-semibold text-white hover:bg-forest-dark transition"
                >
                    Simpan Perubahan
                </button>
                <a
                    href="{{ route('admin.items.index') }}"
                    class="rounded-lg border border-[#D1D5DB] bg-white px-4 py-2.5 text-sm font-medium text-[#6B7280] hover:text-[#1F2937] transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
