<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingStoreRequest;
use App\Models\Booking;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class BookingController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang masih kosong. Pilih minimal 1 barang terlebih dahulu.');
        }

        $items = Item::with('category')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $cartItems = [];
        $totalPerHari = 0;

        foreach ($cart as $itemId => $entry) {
            if (! $items->has($itemId)) {
                continue;
            }

            $item = $items->get($itemId);
            $jumlah = max(1, (int) ($entry['jumlah'] ?? 1));
            $subtotalPerHari = $item->harga * $jumlah;

            $cartItems[] = [
                'item' => $item,
                'jumlah' => $jumlah,
                'subtotal_per_hari' => $subtotalPerHari,
            ];

            $totalPerHari += $subtotalPerHari;
        }

        if (empty($cartItems)) {
            session()->forget('cart');

            return redirect()
                ->route('cart.index')
                ->with('error', 'Barang di keranjang sudah tidak tersedia.');
        }

        $jenisJaminanOptions = Booking::JENIS_JAMINAN;

        return view('booking.create', compact('cartItems', 'totalPerHari', 'jenisJaminanOptions'));
    }

    public function store(BookingStoreRequest $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang masih kosong. Pilih minimal 1 barang terlebih dahulu.');
        }

        $validated = $request->validated();
        $tanggalAmbil = Carbon::parse($validated['tanggal_ambil'])->startOfDay();
        $tanggalKembali = Carbon::parse($validated['tanggal_kembali'])->startOfDay();

        // Rumus PRD Bagian 7:
        // selisih = max(tanggal_kembali - tanggal_ambil, 1)
        // lama_sewa = 1 + (selisih - 1) * 0.5
        $selisih = max((int) $tanggalAmbil->diffInDays($tanggalKembali), 1);
        $lamaSewa = 1 + ($selisih - 1) * 0.5;

        try {
            $booking = DB::transaction(function () use ($cart, $validated, $tanggalAmbil, $tanggalKembali, $lamaSewa) {
                $itemIds = array_keys($cart);
                $items = Item::whereIn('id', $itemIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $preparedItems = [];
                $totalHarga = 0;

                foreach ($cart as $itemId => $entry) {
                    $jumlah = max(1, (int) ($entry['jumlah'] ?? 1));

                    if (! $items->has($itemId)) {
                        throw new RuntimeException('Salah satu barang di keranjang sudah tidak tersedia.');
                    }

                    $item = $items->get($itemId);

                    if ($item->stok < $jumlah) {
                        $pesan = $item->stok === 0
                            ? "{$item->nama} sedang habis."
                            : "{$item->nama} tinggal {$item->stok}.";
                        throw new RuntimeException($pesan);
                    }

                    $subtotal = (int) round($item->harga * $jumlah * $lamaSewa);
                    $totalHarga += $subtotal;

                    $preparedItems[] = [
                        'item' => $item,
                        'jumlah' => $jumlah,
                        'harga_saat_booking' => $item->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                // Generate kode booking CMP-YYYYMMDD-NNN (berdasarkan tanggal booking dibuat)
                $prefix = 'CMP-' . now()->format('Ymd') . '-';
                $lastBooking = Booking::where('kode_booking', 'like', $prefix . '%')
                    ->orderByDesc('kode_booking')
                    ->lockForUpdate()
                    ->first();

                $nextNumber = $lastBooking
                    ? ((int) substr($lastBooking->kode_booking, -3)) + 1
                    : 1;

                $kodeBooking = $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

                $booking = Booking::create([
                    'kode_booking' => $kodeBooking,
                    'nama_pelanggan' => $validated['nama_pelanggan'],
                    'no_whatsapp' => $validated['no_whatsapp'],
                    'jenis_jaminan' => $validated['jenis_jaminan'],
                    'tanggal_ambil' => $tanggalAmbil->toDateString(),
                    'tanggal_kembali' => $tanggalKembali->toDateString(),
                    'lama_sewa' => $lamaSewa,
                    'total_harga' => $totalHarga,
                    'status' => Booking::STATUS_DIPESAN,
                ]);

                foreach ($preparedItems as $row) {
                    $booking->bookingItems()->create([
                        'item_id' => $row['item']->id,
                        'jumlah' => $row['jumlah'],
                        'harga_saat_booking' => $row['harga_saat_booking'],
                        'subtotal' => $row['subtotal'],
                    ]);

                    $row['item']->decrement('stok', $row['jumlah']);
                }

                return $booking;
            });
        } catch (RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()
            ->route('booking.success', $booking->kode_booking)
            ->with('success', 'Booking berhasil disimpan!');
    }

    public function success(string $kode): View
    {
        $booking = Booking::with('bookingItems.item')
            ->where('kode_booking', $kode)
            ->firstOrFail();

        return view('booking.success', compact('booking'));
    }
}
