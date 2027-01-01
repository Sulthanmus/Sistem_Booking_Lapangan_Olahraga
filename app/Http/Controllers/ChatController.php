<?php

namespace App\Http\Controllers;

use App\Models\Percakapan;
use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function pelanggan(Request $request)
    {
        $percakapan = Percakapan::untukPelanggan(Auth::user());
        $this->tandaiDibaca($percakapan);
        $percakapan->load(['pesan.pengirim']);

        $draft = mb_substr(trim((string) $request->query('topik', '')), 0, 300);

        return view('chat.index', compact('percakapan', 'draft'));
    }

    public function kirimPelanggan(Request $request)
    {
        $data = $request->validate([
            'isi' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $percakapan = Percakapan::untukPelanggan(Auth::user());
        $this->simpan($percakapan, $data['isi']);

        return redirect()->route('chat')->with('success', 'Pesan terkirim. Admin akan membalas di sini.');
    }

    public function adminIndex()
    {
        $percakapan = Percakapan::with(['user', 'pesanTerakhir.pengirim'])
            ->withCount(['pesan as belum_dibaca' => function ($q) {
                $q->whereNull('dibaca_pada')
                    ->whereHas('pengirim', fn ($pengirim) => $pengirim->where('role', 'pelanggan'));
            }])
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('admin.pesan.index', compact('percakapan'));
    }

    public function adminShow(Percakapan $percakapan)
    {
        $this->tandaiDibaca($percakapan);
        $percakapan->load(['user', 'pesan.pengirim']);

        return view('admin.pesan.show', compact('percakapan'));
    }

    public function kirimAdmin(Request $request, Percakapan $percakapan)
    {
        $data = $request->validate([
            'isi' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $this->simpan($percakapan, $data['isi']);

        return redirect()->route('admin.pesan.show', $percakapan)
            ->with('success', 'Balasan terkirim.');
    }

    private function simpan(Percakapan $percakapan, string $isi): void
    {
        $percakapan->pesan()->create([
            'id_pengirim' => Auth::id(),
            'isi' => trim($isi),
        ]);
        $percakapan->touch();
    }

    private function tandaiDibaca(Percakapan $percakapan): void
    {
        $percakapan->pesan()
            ->where('id_pengirim', '!=', Auth::id())
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);
    }
}
