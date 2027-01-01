@extends('layouts.app')

@section('title', 'Booking Saya')

@section('content')
<div class="toolbar">
    <div>
        <h1 class="page-title">Booking Saya</h1>
        <p class="muted">Status, riwayat, dan pembatalan booking.</p>
    </div>
    <form class="filters" method="GET">
        <label>Status
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua</option>
                @foreach(['menunggu_pembayaran','menunggu_verifikasi','terkonfirmasi','lunas','dibatalkan'] as $status)
                    <option value="{{ $status }}" @selected(request('status')===$status)>{{ str_replace('_',' ', $status) }}</option>
                @endforeach
            </select>
        </label>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Lapangan</th>
                <th>Jadwal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->kode_booking }}</td>
                    <td>{{ $booking->lapangan->nama_lapangan }}</td>
                    <td>{{ $booking->labelWaktu() }}</td>
                    <td>
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        <div class="muted">DP {{ number_format($booking->jumlah_dp, 0, ',', '.') }}</div>
                    </td>
                    <td>
                        @php $s = $booking->status_booking; @endphp
                        <span class="badge {{ in_array($s,['terkonfirmasi','lunas'])?'badge-ok':($s==='dibatalkan'?'badge-danger':($s==='menunggu_verifikasi'?'badge-info':'badge-warn')) }}">
                            {{ $booking->labelStatus() }}
                        </span>
                    </td>
                    <td class="actions">
                        <a class="btn btn-sm btn-ghost" href="{{ route('booking.show', $booking) }}">Detail</a>
                        @if($booking->status_booking === 'menunggu_pembayaran')
                            <a class="btn btn-sm" href="{{ route('pembayaran.create', ['booking' => $booking, 'jenis' => 'dp']) }}">Bayar DP</a>
                        @endif
                        @if($booking->perluBayarPelunasan())
                            <a class="btn btn-sm btn-accent" href="{{ route('pembayaran.create', ['booking' => $booking, 'jenis' => 'pelunasan']) }}">Pelunasan</a>
                        @endif
                        @if($booking->dapatDibatalkan(auth()->user()))
                            <form method="POST" action="{{ route('booking.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">
                                @csrf
                                <button class="btn btn-sm btn-danger" type="submit">Batalkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada booking.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $bookings->links() }}</div>
@endsection
