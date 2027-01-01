@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="toolbar">
    <div>
        <h1 class="page-title">Verifikasi Pembayaran</h1>
        <p class="muted">Cek bukti. Jika palsu/tidak sesuai, tolak dengan alasan jelas.</p>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Booking</th>
                <th>Pelanggan</th>
                <th>Jenis</th>
                <th>Metode</th>
                <th>Jumlah</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayarans as $p)
                <tr>
                    <td>
                        {{ $p->booking->kode_booking }}
                        <div class="muted">Total Rp {{ number_format($p->booking->total_harga, 0, ',', '.') }}</div>
                    </td>
                    <td>{{ $p->booking->user->nama }}</td>
                    <td><span class="badge badge-info">{{ $p->labelJenis() }}</span></td>
                    <td>{{ str_replace('_',' ', $p->metode_pembayaran) }}</td>
                    <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td>
                        @if($p->bukti_pembayaran)
                            <a href="{{ \App\Support\MediaStorage::url($p->bukti_pembayaran) }}" target="_blank">
                                <img class="thumb" src="{{ \App\Support\MediaStorage::url($p->bukti_pembayaran) }}" alt="Bukti">
                            </a>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        {{ str_replace('_',' ', $p->status_pembayaran) }}
                        @if($p->alasan_tolak)
                            <div class="muted">{{ $p->alasan_tolak }}</div>
                        @endif
                    </td>
                    <td class="actions" style="flex-direction:column;align-items:stretch">
                        @if($p->status_pembayaran === 'menunggu_verifikasi')
                            <form method="POST" action="{{ route('admin.pembayaran.verify', $p) }}">
                                @csrf
                                <button class="btn btn-sm" type="submit">Verifikasi</button>
                            </form>
                            <form method="POST" action="{{ route('admin.pembayaran.reject', $p) }}" class="reject-form">
                                @csrf
                                <label class="muted" style="font-size:0.8rem">Alasan tolak
                                    <input type="text" name="alasan_tolak" required minlength="5" placeholder="Contoh: bukti tidak sesuai / palsu" style="min-width:180px">
                                </label>
                                <button class="btn btn-sm btn-danger" type="submit">Tolak</button>
                            </form>
                        @else
                            <span class="muted">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Belum ada pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $pembayarans->links() }}</div>
@endsection
