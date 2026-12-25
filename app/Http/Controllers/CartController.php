<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartAddRequest;
use App\Http\Requests\CartUpdateRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $itemIds = array_keys($cart);

        $items = Item::with('category')
            ->whereIn('id', $itemIds)
            ->get()
            ->keyBy('id');

        $cartItems = [];
        $totalPerHari = 0;
        $cleanedCart = [];

        foreach ($cart as $itemId => $entry) {
            if (! $items->has($itemId)) {
                continue;
            }

            $item = $items->get($itemId);
            $jumlah = max(1, (int) ($entry['jumlah'] ?? 1));
            $subtotalPerHari = $item->harga * $jumlah;

            $cleanedCart[$itemId] = [
                'item_id' => $item->id,
                'jumlah' => $jumlah,
            ];

            $cartItems[] = [
                'item' => $item,
                'jumlah' => $jumlah,
                'subtotal_per_hari' => $subtotalPerHari,
            ];

            $totalPerHari += $subtotalPerHari;
        }

        if (count($cleanedCart) !== count($cart)) {
            session(['cart' => $cleanedCart]);
        }

        return view('cart.index', compact('cartItems', 'totalPerHari'));
    }

    public function add(CartAddRequest $request, Item $item)
    {
        if ($item->stok < 1) {
            $msg = "Maaf, {$item->nama} sedang habis.";

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $qtyToAdd = (int) ($request->validated()['jumlah'] ?? 1);
        $cart = session('cart', []);
        $currentQty = (int) ($cart[$item->id]['jumlah'] ?? 0);
        $newQty = $currentQty + $qtyToAdd;

        if ($newQty > $item->stok) {
            $msg = "Stok {$item->nama} tinggal {$item->stok}. Jumlah di keranjang tidak boleh melebihi stok.";

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $cart[$item->id] = [
            'item_id' => $item->id,
            'jumlah' => $newQty,
        ];

        session(['cart' => $cart]);

        $msg = "{$item->nama} ditambahkan ke keranjang.";
        $cartCount = collect($cart)->sum('jumlah');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $msg,
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with('success', $msg);
    }

    public function update(CartUpdateRequest $request, Item $item)
    {
        $cart = session('cart', []);

        if (! isset($cart[$item->id])) {
            $msg = 'Barang tidak ditemukan di keranjang.';

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 404)
                : redirect()->route('cart.index')->with('error', $msg);
        }

        $newQty = (int) $request->validated()['jumlah'];

        if ($item->stok < 1) {
            unset($cart[$item->id]);
            session(['cart' => $cart]);
            $msg = "{$item->nama} sedang habis dan dihapus dari keranjang.";

            return $request->expectsJson()
                ? response()->json(['message' => $msg, 'removed' => true], 422)
                : redirect()->route('cart.index')->with('error', $msg);
        }

        if ($newQty > $item->stok) {
            $msg = "Stok {$item->nama} tinggal {$item->stok}.";

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : redirect()->route('cart.index')->with('error', $msg);
        }

        $cart[$item->id]['jumlah'] = $newQty;
        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            $itemsInCart = Item::whereIn('id', array_keys($cart))->get()->keyBy('id');
            $totalUnit = 0;
            $totalPerHari = 0;

            foreach ($cart as $id => $entry) {
                if (! $itemsInCart->has($id)) {
                    continue;
                }
                $qty = max(1, (int) ($entry['jumlah'] ?? 1));
                $totalUnit += $qty;
                $totalPerHari += $itemsInCart->get($id)->harga * $qty;
            }

            return response()->json([
                'jumlah' => $newQty,
                'stok' => $item->stok,
                'subtotal_per_hari' => $item->harga * $newQty,
                'total_unit' => $totalUnit,
                'total_per_hari' => $totalPerHari,
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Item $item): RedirectResponse
    {
        $cart = session('cart', []);

        if (isset($cart[$item->id])) {
            unset($cart[$item->id]);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('success', "{$item->nama} dihapus dari keranjang.");
    }
}
