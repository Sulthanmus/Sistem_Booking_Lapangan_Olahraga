<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Jadwal;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Batalkan booking yang lewat batas bayar DP dan lepaskan slot.
     */
    public static function lepasKadaluarsa(): int
    {
        $kadaluarsa = Booking::query()
            ->whereIn('status_booking', ['menunggu_pembayaran', 'menunggu_verifikasi'])
            ->whereNotNull('batas_bayar_dp')
            ->where('batas_bayar_dp', '<', now())
            ->whereDoesntHave('pembayarans', function ($q) {
                $q->where('jenis', 'dp')->where('status_pembayaran', 'diverifikasi');
            })
            ->get();

        $count = 0;
        foreach ($kadaluarsa as $booking) {
            self::batalkan($booking, 'Otomatis dibatalkan: batas waktu bayar DP habis.');
            $count++;
        }

        return $count;
    }

    public static function batalkan(Booking $booking, ?string $alasan = null): void
    {
        DB::transaction(function () use ($booking, $alasan) {
            $booking->refresh();

            if ($booking->status_booking === 'dibatalkan') {
                return;
            }

            $booking->update(['status_booking' => 'dibatalkan']);

            $slotIds = $booking->jadwals()->pluck('jadwal.id_jadwal');
            if ($booking->id_jadwal) {
                $slotIds->push($booking->id_jadwal);
            }

            if ($slotIds->isNotEmpty()) {
                Jadwal::whereIn('id_jadwal', $slotIds->unique()->all())
                    ->update(['status' => 'tersedia']);
            }

            $booking->pembayarans()
                ->where('status_pembayaran', 'menunggu_verifikasi')
                ->update([
                    'status_pembayaran' => 'ditolak',
                    'alasan_tolak' => $alasan ?: 'Booking dibatalkan.',
                ]);
        });
    }

    public static function jadwalPunyaBookingAktif(int $idJadwal, ?int $kecualiBookingId = null): bool
    {
        return Booking::query()
            ->where('status_booking', '!=', 'dibatalkan')
            ->when($kecualiBookingId, fn ($q) => $q->where('id_booking', '!=', $kecualiBookingId))
            ->where(function ($q) use ($idJadwal) {
                $q->where('id_jadwal', $idJadwal)
                    ->orWhereHas('jadwals', fn ($rel) => $rel->where('jadwal.id_jadwal', $idJadwal));
            })
            ->exists();
    }

    /**
     * @param  array<int>  $ids
     */
    public static function validasiSlot(array $ids, bool $lock = false): Collection
    {
        $max = (int) config('pembayaran.max_jam_booking', 6);
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $ids = array_values(array_filter($ids));

        if ($ids === []) {
            throw new \RuntimeException('Pilih minimal satu jam.');
        }

        if (count($ids) > $max) {
            throw new \RuntimeException("Maksimal {$max} jam dalam satu booking.");
        }

        $query = Jadwal::with('lapangan')->whereIn('id_jadwal', $ids)->orderBy('id_jadwal');
        if ($lock) {
            $query->lockForUpdate();
        }

        $slots = $query->get()->sortBy(fn ($slot) => $slot->tanggal->format('Y-m-d').' '.$slot->jam_mulai)->values();

        if ($slots->count() !== count($ids)) {
            throw new \RuntimeException('Ada jadwal yang tidak ditemukan.');
        }

        $lapanganId = $slots->first()->id_lapangan;
        $tanggal = $slots->first()->tanggal->toDateString();

        foreach ($slots as $i => $slot) {
            if ((int) $slot->id_lapangan !== (int) $lapanganId || $slot->tanggal->toDateString() !== $tanggal) {
                throw new \RuntimeException('Semua jam harus di lapangan dan tanggal yang sama.');
            }

            if ($slot->lapangan->status !== 'aktif') {
                throw new \RuntimeException('Lapangan tidak aktif.');
            }

            if ($slot->status !== 'tersedia') {
                throw new \RuntimeException('Salah satu jam sudah tidak tersedia. Pilih ulang.');
            }

            if (self::jadwalPunyaBookingAktif($slot->id_jadwal)) {
                throw new \RuntimeException('Salah satu jam sudah dibooking.');
            }

            if ($i > 0) {
                $prev = $slots[$i - 1];
                if (substr((string) $prev->jam_selesai, 0, 5) !== substr((string) $slot->jam_mulai, 0, 5)) {
                    throw new \RuntimeException('Jam yang dipilih harus berurutan, tanpa jeda atau slot yang sudah terisi.');
                }
            }
        }

        return $slots;
    }

    public static function hitungTotal(Collection $slots): float
    {
        return round((float) $slots->sum(
            fn ($slot) => (float) $slot->lapangan->harga_per_jam * $slot->durasiJam()
        ), 2);
    }
}
