<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $rawKategori = $request->query('kategori');
        $kategori = (is_string($rawKategori) && ctype_digit($rawKategori))
            ? (int) $rawKategori
            : null;

        $categories = Category::orderBy('nama')->get();

        if ($kategori !== null && ! $categories->contains('id', $kategori)) {
            $kategori = null;
        }

        $activeCategory = $kategori !== null
            ? $categories->firstWhere('id', $kategori)
            : null;

        // Jika kata pencarian sama persis dengan nama kategori (misal "tenda" atau "tas"),
        // tampilkan hanya barang dari kategori tersebut agar tidak tercampur barang lain.
        $matchedCategoryBySearch = $cari !== ''
            ? $categories->first(fn ($c) => mb_strtolower($c->nama) === mb_strtolower($cari))
            : null;

        $items = Item::query()
            ->with('category')
            ->when($kategori !== null, fn ($q) => $q->where('category_id', $kategori))
            ->when($cari !== '', function ($q) use ($cari, $matchedCategoryBySearch) {
                if ($matchedCategoryBySearch) {
                    $q->where('category_id', $matchedCategoryBySearch->id);
                } else {
                    $q->where('nama', 'like', "%{$cari}%");
                }
            })
            ->orderByRaw('stok = 0')
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString()
            ->fragment('katalog');

        return view('home', compact('items', 'categories', 'cari', 'kategori', 'activeCategory'));
    }

    public function show(Item $item): View
    {
        $item->load('category');

        return view('catalog.show', compact('item'));
    }
}
