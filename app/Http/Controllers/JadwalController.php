<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Lapangan;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $jadwals = Jadwal::with('lapangan')
            ->when($request->id_lapangan, fn ($q) => $q->where('id_lapangan', $request->id_lapangan))
            ->when($request->tanggal, fn ($q) => $q->whereDate('tanggal', $request->tanggal))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->paginate(20)
            ->withQueryString();

        $lapangans = Lapangan::orderBy('nama_lapangan')->get();

        return view('admin.jadwal.index', compact('jadwals', 'lapangans'));
    }

    public function create()
    {
        $lapangans = Lapangan::orderBy('nama_lapangan')->get();

        return view('admin.jadwal.form', [
            'jadwal' => new Jadwal,
            'lapangans' => $lapangans,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->assertTidakOverlap($data);

        Jadwal::create($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $lapangans = Lapangan::orderBy('nama_lapangan')->get();

        return view('admin.jadwal.form', compact('jadwal', 'lapangans'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        if ($request->status === 'tersedia' && BookingService::jadwalPunyaBookingAktif($jadwal->id_jadwal)) {
            return back()->with('error', 'Jadwal sudah dibooking. Batalkan booking terlebih dahulu.');
        }

        $data = $this->validated($request);
        $this->assertTidakOverlap($data, $jadwal->id_jadwal);
        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        if ($jadwal->status === 'dibooking' || BookingService::jadwalPunyaBookingAktif($jadwal->id_jadwal)) {
            return back()->with('error', 'Tidak dapat menghapus jadwal yang sudah dibooking.');
        }

        if (\Illuminate\Support\Facades\DB::table('booking_jadwal')->where('id_jadwal', $jadwal->id_jadwal)->exists()) {
            return back()->with('error', 'Jadwal ini masih terkait riwayat booking, tidak dapat dihapus.');
        }

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'id_lapangan' => ['required', 'exists:lapangan,id_lapangan'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'jam_selesai' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/', 'after:jam_mulai'],
            'status' => ['required', 'in:tersedia,dibooking'],
        ]);

        $data['jam_mulai'] = substr($data['jam_mulai'], 0, 5);
        $data['jam_selesai'] = substr($data['jam_selesai'], 0, 5);

        return $data;
    }

    private function assertTidakOverlap(array $data, ?int $kecualiId = null): void
    {
        $mulai = $data['jam_mulai'];
        $selesai = $data['jam_selesai'];

        $overlap = Jadwal::query()
            ->where('id_lapangan', $data['id_lapangan'])
            ->whereDate('tanggal', $data['tanggal'])
            ->when($kecualiId, fn ($q) => $q->where('id_jadwal', '!=', $kecualiId))
            ->where(function ($q) use ($mulai, $selesai) {
                // overlap jika mulai < selesai_lain AND selesai > mulai_lain
                $q->where('jam_mulai', '<', $selesai)
                    ->where('jam_selesai', '>', $mulai);
            })
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jam bentrok dengan jadwal lain di lapangan & tanggal yang sama.',
            ]);
        }
    }
}
