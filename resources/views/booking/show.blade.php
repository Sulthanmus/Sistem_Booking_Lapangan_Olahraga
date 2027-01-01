@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')
<div class="toolbar">
    <div>
        <p class="muted"><a href="{{ auth()->user()->isPelanggan() ? route('booking.mine') : route('admin.booking.index') }}">&larr; Kembali</a></p>
        <h1 class="page-title">{{ $booking->kode_booking }}</h1>
    </div>
    <span class="badge badge-info">{{ $booking->labelStatus() }}</span>
</div>

<div class="grid grid-2">
    <div class="panel stack">
        <div><strong>Pelanggan</strong><div class="muted">{{ $booking->user->nama }}</div></div>
        <div><strong>Lapangan</strong><div class="muted">{{ $booking->lapangan->nama_lapangan }}</div></div>
        <div><strong>Jadwal Main</strong><div class="muted">{{ $booking->labelWaktu() }}</div></div>
        <div><strong>Tanggal Booking</strong><div class="muted">{{ $booking->tanggal_booking->format('d/m/Y H:i') }}</div></div>
        @if($booking->batas_bayar_dp && $booking->perluBayarDp())
            <div>
                <strong>Batas Bayar DP</strong>
                <div class="muted">{{ $booking->batas_bayar_dp->format('d/m/Y H:i') }}
                    @if($booking->batas_bayar_dp->isPast())
                        <span class="badge badge-danger">Kadaluarsa</span>
                    @endif
                </div>
            </div>
        @endif
        <div><strong>Total</strong><div class="price">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</div></div>
        <div><strong>DP</strong><div class="muted">Rp {{ number_format($booking->jumlah_dp, 0, ',', '.') }}</div></div>
        <div><strong>Sisa</strong><div class="muted">Rp {{ number_format($booking->sisa_bayar, 0, ',', '.') }}</div></div>
    </div>
    <div class="panel stack">
        <h3 style="margin:0">Riwayat Pembayaran</h3>

        @forelse($booking->pembayarans->sortByDesc('id_pembayaran') as $p)
            <div class="pay-history-item">
                <div class="actions" style="justify-content:space-between">
                    <strong>{{ $p->labelJenis() }}</strong>
                    <span class="badge {{ $p->status_pembayaran==='diverifikasi'?'badge-ok':($p->status_pembayaran==='ditolak'?'badge-danger':'badge-warn') }}">
                        {{ str_replace('_',' ', $p->status_pembayaran) }}
                    </span>
                </div>
                <div class="muted">{{ str_replace('_',' ', $p->metode_pembayaran) }} · Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
                @if($p->bukti_pembayaran)
                    <a href="{{ \App\Support\MediaStorage::url($p->bukti_pembayaran) }}" target="_blank">
                        <img class="thumb" src="{{ \App\Support\MediaStorage::url($p->bukti_pembayaran) }}" alt="Bukti">
                    </a>
                @endif
                @if($p->status_pembayaran === 'ditolak' && $p->alasan_tolak)
                    <div class="alert alert-error" style="margin:0.5rem 0 0">Alasan tolak: {{ $p->alasan_tolak }}</div>
                @endif
            </div>
        @empty
            <p class="muted">Belum ada pembayaran.</p>
        @endforelse

        <div class="actions">
            @if(auth()->user()->isPelanggan())
                @if($booking->status_booking === 'menunggu_pembayaran' || ($booking->pembayarans->where('jenis','dp')->where('status_pembayaran','ditolak')->isNotEmpty() && $booking->status_booking === 'menunggu_pembayaran'))
                    <a class="btn" href="{{ route('pembayaran.create', ['booking' => $booking, 'jenis' => 'dp']) }}">Bayar / Unggah Ulang DP</a>
                @endif
                @if($booking->status_booking === 'menunggu_verifikasi' && $booking->pembayarans->where('status_pembayaran','menunggu_verifikasi')->where('jenis','dp')->isNotEmpty())
                    <a class="btn btn-ghost" href="{{ route('pembayaran.create', ['booking' => $booking, 'jenis' => 'dp']) }}">Ubah Bukti DP</a>
                @endif
                @if($booking->perluBayarPelunasan())
                    <a class="btn btn-accent" href="{{ route('pembayaran.create', ['booking' => $booking, 'jenis' => 'pelunasan']) }}">Bayar Pelunasan</a>
                @endif
                @if($booking->status_booking === 'menunggu_verifikasi' && $booking->pembayarans->where('status_pembayaran','menunggu_verifikasi')->where('jenis','pelunasan')->isNotEmpty())
                    <a class="btn btn-ghost" href="{{ route('pembayaran.create', ['booking' => $booking, 'jenis' => 'pelunasan']) }}">Ubah Bukti Pelunasan</a>
                @endif
            @endif
            @if($booking->dapatDibatalkan(auth()->user()) && (auth()->user()->isPelanggan() || auth()->user()->isAdmin()))
                <form method="POST" action="{{ auth()->user()->isAdmin() ? route('admin.booking.cancel', $booking) : route('booking.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking? Slot akan dibuka lagi.')">
                    @csrf
                    <button class="btn btn-danger" type="submit">Batalkan</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
