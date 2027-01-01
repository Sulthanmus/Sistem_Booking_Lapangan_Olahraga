<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        BookingService::lepasKadaluarsa();

        $ids = $this->idsFromRequest($request);

        try {
            $slots = BookingService::validasiSlot($ids);
        } catch (\RuntimeException $e) {
            $lapanganId = Jadwal::whereIn('id_jadwal', $ids)->value('id_lapangan');

            return $lapanganId
                ? redirect()->route('lapangan.show', $lapanganId)->with('error', $e->getMessage())
                : back()->with('error', $e->getMessage());
        }

        $total = BookingService::hitungTotal($slots);
        $dp = Booking::hitungDp($total);
        $batasJam = (int) config('pembayaran.batas_bayar_dp_jam', 2);
        $jadwal = $slots->first();

        return view('booking.create', compact('slots', 'jadwal', 'total', 'dp', 'batasJam'));
    }

    public function store(Request $request)
    {
        BookingService::lepasKadaluarsa();

        $ids = $this->idsFromRequest($request);

        try {
            $booking = DB::transaction(function () use ($ids) {
                $slots = BookingService::validasiSlot($ids, true);
                $jadwal = $slots->first();
                $total = BookingService::hitungTotal($slots);
                $dp = Booking::hitungDp($total);
                $batasJam = (int) config('pembayaran.batas_bayar_dp_jam', 2);

                $booking = Booking::create([
                    'kode_booking' => Booking::generateKode(),
                    'id_user' => Auth::id(),
                    'id_lapangan' => $jadwal->id_lapangan,
                    'id_jadwal' => $jadwal->id_jadwal,
                    'tanggal_booking' => now(),
                    'batas_bayar_dp' => now()->addHours($batasJam),
                    'total_harga' => $total,
                    'jumlah_dp' => $dp['jumlah_dp'],
                    'sisa_bayar' => $dp['sisa_bayar'],
                    'status_booking' => 'menunggu_pembayaran',
                ]);

                $booking->jadwals()->sync($slots->pluck('id_jadwal')->all());
                Jadwal::whereIn('id_jadwal', $slots->pluck('id_jadwal'))->update(['status' => 'dibooking']);

                return $booking;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('pembayaran.create', ['booking' => $booking->id_booking, 'jenis' => 'dp'])
            ->with('success', 'Booking dibuat. Bayar DP sebelum batas waktu agar jadwal tidak dibuka lagi.');
    }

    public function mine(Request $request)
    {
        BookingService::lepasKadaluarsa();

        $bookings = Booking::with(['lapangan', 'jadwal', 'jadwals', 'pembayarans'])
            ->where('id_user', Auth::id())
            ->when($request->status, fn ($q) => $q->where('status_booking', $request->status))
            ->latest('tanggal_booking')
            ->paginate(10)
            ->withQueryString();

        return view('booking.mine', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        BookingService::lepasKadaluarsa();
        $this->authorizeOwnerOrStaff($booking);
        $booking->refresh();
        $booking->load(['lapangan', 'jadwal', 'jadwals', 'pembayarans', 'user']);

        return view('booking.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->id_user === Auth::id() || Auth::user()->isAdmin(), 403);

        if (! $booking->dapatDibatalkan(Auth::user())) {
            return back()->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        BookingService::batalkan($booking, Auth::user()->isAdmin()
            ? 'Dibatalkan oleh admin.'
            : 'Dibatalkan oleh pelanggan.');

        $redirect = Auth::user()->isAdmin()
            ? route('admin.booking.index')
            : route('booking.mine');

        return redirect($redirect)->with('success', 'Booking berhasil dibatalkan. Slot jadwal dibuka kembali.');
    }

    public function adminIndex(Request $request)
    {
        BookingService::lepasKadaluarsa();

        $bookings = Booking::with(['user', 'lapangan', 'jadwal', 'jadwals', 'pembayarans'])
            ->when($request->status, fn ($q) => $q->where('status_booking', $request->status))
            ->latest('tanggal_booking')
            ->paginate(15)
            ->withQueryString();

        return view('admin.booking.index', compact('bookings'));
    }

    private function idsFromRequest(Request $request): array
    {
        $raw = $request->input('id_jadwal', []);
        $ids = is_array($raw) ? $raw : [$raw];

        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }

    private function authorizeOwnerOrStaff(Booking $booking): void
    {
        $user = Auth::user();
        if ($booking->id_user !== $user->id && ! $user->isAdmin() && ! $user->isPemilik()) {
            abort(403);
        }
    }
}
