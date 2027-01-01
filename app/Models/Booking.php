<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $table = 'booking';

    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'kode_booking',
        'id_user',
        'id_lapangan',
        'id_jadwal',
        'tanggal_booking',
        'batas_bayar_dp',
        'total_harga',
        'jumlah_dp',
        'sisa_bayar',
        'status_booking',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'datetime',
            'batas_bayar_dp' => 'datetime',
            'total_harga' => 'decimal:2',
            'jumlah_dp' => 'decimal:2',
            'sisa_bayar' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan', 'id_lapangan');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    public function jadwals(): BelongsToMany
    {
        return $this->belongsToMany(Jadwal::class, 'booking_jadwal', 'id_booking', 'id_jadwal')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai');
    }

    public function slotTerpakai()
    {
        $slots = $this->relationLoaded('jadwals')
            ? $this->jadwals
            : $this->jadwals()->get();

        if ($slots->isEmpty() && $this->jadwal) {
            return collect([$this->jadwal]);
        }

        return $slots->sortBy(fn ($slot) => $slot->jam_mulai)->values();
    }

    public function durasiTotalJam(): float
    {
        return (float) $this->slotTerpakai()->sum(fn ($slot) => $slot->durasiJam());
    }

    public function labelWaktu(): string
    {
        $slots = $this->slotTerpakai();
        if ($slots->isEmpty()) {
            return '—';
        }

        $first = $slots->first();
        $last = $slots->last();
        $jam = $this->durasiTotalJam();
        $jamLabel = abs($jam - round($jam)) < 0.01
            ? (string) (int) round($jam)
            : number_format($jam, 1, ',', '.');

        return $first->tanggal->translatedFormat('d M Y')
            .', '.substr($first->jam_mulai, 0, 5)
            .'–'.substr($last->jam_selesai, 0, 5)
            .' ('.$jamLabel.' jam)';
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_booking', 'id_booking');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_booking', 'id_booking')->latestOfMany('id_pembayaran');
    }

    public static function generateKode(): string
    {
        do {
            $kode = 'BK'.now()->format('ymd').strtoupper(Str::random(4));
        } while (self::where('kode_booking', $kode)->exists());

        return $kode;
    }

    public static function hitungDp(float $total): array
    {
        $persen = (int) config('pembayaran.dp_persen', 30);
        $dp = (int) round($total * $persen / 100);
        $sisa = max((int) round($total) - $dp, 0);

        return [
            'persen' => $persen,
            'jumlah_dp' => $dp,
            'sisa_bayar' => $sisa,
        ];
    }

    public function dapatDibatalkan(?User $user = null): bool
    {
        // Admin boleh batalkan selama belum dibatalkan (untuk bebaskan slot)
        if ($user && $user->isAdmin()) {
            return $this->status_booking !== 'dibatalkan';
        }

        // Pelanggan hanya sebelum DP diverifikasi
        return in_array($this->status_booking, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)
            && ! $this->dpSudahDiverifikasi();
    }

    public function dpSudahDiverifikasi(): bool
    {
        return $this->pembayarans()
            ->where('jenis', 'dp')
            ->where('status_pembayaran', 'diverifikasi')
            ->exists();
    }

    public function perluBayarDp(): bool
    {
        if ($this->dpSudahDiverifikasi()) {
            return false;
        }

        return in_array($this->status_booking, ['menunggu_pembayaran', 'menunggu_verifikasi'], true);
    }

    public function perluBayarPelunasan(): bool
    {
        return $this->dpSudahDiverifikasi()
            && in_array($this->status_booking, ['terkonfirmasi'], true)
            && (float) $this->sisa_bayar > 0;
    }

    public function labelStatus(): string
    {
        return match ($this->status_booking) {
            'menunggu_pembayaran' => 'Menunggu DP',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'terkonfirmasi' => 'DP Diterima (Belum Lunas)',
            'lunas' => 'Lunas',
            'dibatalkan' => 'Dibatalkan',
            default => str_replace('_', ' ', $this->status_booking),
        };
    }
}
