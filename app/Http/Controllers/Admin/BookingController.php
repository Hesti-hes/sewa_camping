<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookingStatusRequest;
use App\Models\Booking;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $kode = trim((string) $request->query('kode', ''));
        $status = (string) $request->query('status', '');

        $bookings = Booking::query()
            ->when($kode !== '', function ($q) use ($kode) {
                $q->where(function ($sub) use ($kode) {
                    $sub->where('kode_booking', 'like', "%{$kode}%")
                        ->orWhere('nama_pelanggan', 'like', "%{$kode}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'kode', 'status'));
    }

    public function show(Booking $booking): View
    {
        $booking->load('bookingItems.item');
        $allowedStatuses = $booking->allowedNextStatuses();

        return view('admin.bookings.show', compact('booking', 'allowedStatuses'));
    }

    public function updateStatus(BookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $newStatus = $request->validated()['status'];

        try {
            $restoredStock = DB::transaction(function () use ($booking, $newStatus): bool {
                $lockedBooking = Booking::with('bookingItems')
                    ->whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! in_array($newStatus, $lockedBooking->allowedNextStatuses(), true)) {
                    throw new RuntimeException('Status booking sudah berubah atau bersifat final.');
                }

                $lockedBooking->update(['status' => $newStatus]);

                $shouldRestoreStock = in_array(
                    $newStatus,
                    [Booking::STATUS_SELESAI, Booking::STATUS_DIBATALKAN],
                    true
                );

                if ($shouldRestoreStock) {
                    foreach ($lockedBooking->bookingItems as $bookingItem) {
                        Item::whereKey($bookingItem->item_id)
                            ->lockForUpdate()
                            ->increment('stok', $bookingItem->jumlah);
                    }
                }

                return $shouldRestoreStock;
            });
        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.bookings.show', $booking)
                ->with('error', $e->getMessage());
        }

        $message = $restoredStock
            ? "Status booking diubah menjadi '{$newStatus}' dan stok barang telah dikembalikan."
            : "Status booking berhasil diubah menjadi '{$newStatus}'.";

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', $message);
    }
}
