<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function create(Booking $booking, Request $request)
    {
        abort_unless($booking->id_user === Auth::id(), 403);

        $jenis = $request->query('jenis');
        if (! in_array($jenis, ['dp', 'pelunasan'], true)) {
            $jenis = $booking->dpSudahDiverifikasi() ? 'pelunasan' : 'dp';
        }

        if ($jenis === 'dp') {
            $boleh = $booking->perluBayarDp()
                || ($booking->status_booking === 'menunggu_verifikasi' && ! $booking->dpSudahDiverifikasi());
            if (! $boleh) {
                return redirect()->route('booking.show', $booking->id_booking)
                    ->with('error', 'Pembayaran DP tidak diperlukan untuk status booking ini.');
            }
            $jumlah = (float) $booking->jumlah_dp;
        } else {
            $pendingPelunasan = $booking->pembayarans()
                ->where('jenis', 'pelunasan')
                ->where('status_pembayaran', 'menunggu_verifikasi')
                ->exists();

            $boleh = $booking->perluBayarPelunasan() || $pendingPelunasan;
            if (! $boleh) {
                return redirect()->route('booking.show', $booking->id_booking)
                    ->with('error', 'Pelunasan belum tersedia atau sudah lunas.');
            }
            $jumlah = (float) $booking->sisa_bayar;
        }

        $pembayaran = $booking->pembayarans()
            ->where('jenis', $jenis)
            ->latest('id_pembayaran')
            ->first();

        return view('pembayaran.create', compact('booking', 'pembayaran', 'jenis', 'jumlah'));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->id_user === Auth::id(), 403);

        $data = $request->validate([
            'jenis' => ['required', 'in:dp,pelunasan'],
            'metode_pembayaran' => ['required', 'in:transfer_bank,e_wallet,qris'],
            'bukti_pembayaran' => ['required', 'image', 'max:2048'],
        ]);

        $jenis = $data['jenis'];

        if ($jenis === 'dp') {
            if ($booking->dpSudahDiverifikasi() || ! in_array($booking->status_booking, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
                return back()->with('error', 'Tidak dapat mengunggah DP untuk booking ini.');
            }
            $jumlah = (float) $booking->jumlah_dp;
        } else {
            if (! $booking->dpSudahDiverifikasi() || (float) $booking->sisa_bayar <= 0) {
                return back()->with('error', 'Tidak dapat mengunggah pelunasan untuk booking ini.');
            }
            if (! in_array($booking->status_booking, ['terkonfirmasi', 'menunggu_verifikasi'], true)) {
                return back()->with('error', 'Pelunasan hanya untuk booking yang DP-nya sudah diterima.');
            }
            $jumlah = (float) $booking->sisa_bayar;
        }

        $path = $request->file('bukti_pembayaran')->store('bukti', 'public');

        DB::transaction(function () use ($booking, $data, $path, $jenis, $jumlah) {
            $existing = $booking->pembayarans()
                ->where('jenis', $jenis)
                ->whereIn('status_pembayaran', ['menunggu_verifikasi', 'ditolak'])
                ->latest('id_pembayaran')
                ->first();

            if ($existing && $existing->status_pembayaran !== 'diverifikasi') {
                if ($existing->bukti_pembayaran) {
                    Storage::disk('public')->delete($existing->bukti_pembayaran);
                }
                $existing->update([
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'jumlah' => $jumlah,
                    'tanggal_pembayaran' => now(),
                    'bukti_pembayaran' => $path,
                    'status_pembayaran' => 'menunggu_verifikasi',
                    'alasan_tolak' => null,
                ]);
            } else {
                Pembayaran::create([
                    'id_booking' => $booking->id_booking,
                    'jenis' => $jenis,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'jumlah' => $jumlah,
                    'tanggal_pembayaran' => now(),
                    'bukti_pembayaran' => $path,
                    'status_pembayaran' => 'menunggu_verifikasi',
                ]);
            }

            $booking->update(['status_booking' => 'menunggu_verifikasi']);
        });

        $label = $jenis === 'dp' ? 'DP' : 'pelunasan';

        return redirect()->route('booking.show', $booking->id_booking)
            ->with('success', "Bukti {$label} diunggah. Menunggu verifikasi admin.");
    }

    public function adminIndex()
    {
        $pembayarans = Pembayaran::with(['booking.user', 'booking.lapangan'])
            ->latest('tanggal_pembayaran')
            ->paginate(15);

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function verify(Pembayaran $pembayaran)
    {
        if ($pembayaran->status_pembayaran !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        DB::transaction(function () use ($pembayaran) {
            $pembayaran->update([
                'status_pembayaran' => 'diverifikasi',
                'alasan_tolak' => null,
            ]);

            $booking = $pembayaran->booking()->lockForUpdate()->first();

            if ($pembayaran->jenis === 'dp') {
                $booking->update([
                    'status_booking' => (float) $booking->sisa_bayar > 0 ? 'terkonfirmasi' : 'lunas',
                ]);
            } else {
                $booking->update([
                    'sisa_bayar' => 0,
                    'status_booking' => 'lunas',
                ]);
            }
        });

        $label = $pembayaran->jenis === 'dp' ? 'DP' : 'Pelunasan';

        return back()->with('success', "{$label} diverifikasi.");
    }

    public function reject(Request $request, Pembayaran $pembayaran)
    {
        if ($pembayaran->status_pembayaran !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $data = $request->validate([
            'alasan_tolak' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        DB::transaction(function () use ($pembayaran, $data) {
            $pembayaran->update([
                'status_pembayaran' => 'ditolak',
                'alasan_tolak' => $data['alasan_tolak'],
            ]);

            $booking = $pembayaran->booking()->lockForUpdate()->first();

            if ($pembayaran->jenis === 'dp') {
                $booking->update(['status_booking' => 'menunggu_pembayaran']);
            } else {
                $booking->update(['status_booking' => 'terkonfirmasi']);
            }
        });

        return back()->with('success', 'Pembayaran ditolak. Alasan dikirim ke pelanggan.');
    }
}
