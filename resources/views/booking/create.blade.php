@extends('layouts.app')

@section('title', 'Konfirmasi Booking')

@section('content')
@php
    $awal = $slots->first();
    $akhir = $slots->last();
    $durasi = $slots->sum(fn ($slot) => $slot->durasiJam());
    $durasiLabel = abs($durasi - round($durasi)) < 0.01
        ? (int) round($durasi)
        : number_format($durasi, 1, ',', '.');
@endphp

<div class="panel" style="max-width:640px">
    <h1 class="page-title">Konfirmasi Booking</h1>
    <p class="muted">Periksa detail sebelum membuat booking. Semua jam di bawah dipesan sekaligus.</p>

    <dl class="stack" style="margin:1.25rem 0">
        <div><strong>Lapangan</strong><div class="muted">{{ $awal->lapangan->nama_lapangan }}</div></div>
        <div><strong>Tanggal</strong><div class="muted">{{ $awal->tanggal->translatedFormat('d M Y') }}</div></div>
        <div>
            <strong>Jam</strong>
            <div class="muted">{{ substr($awal->jam_mulai,0,5) }} – {{ substr($akhir->jam_selesai,0,5) }} ({{ $durasiLabel }} jam)</div>
        </div>
        <div>
            <strong>Rincian slot</strong>
            <div class="muted">
                @foreach($slots as $slot)
                    {{ substr($slot->jam_mulai,0,5) }}–{{ substr($slot->jam_selesai,0,5) }}@if(!$loop->last), @endif
                @endforeach
            </div>
        </div>
        <div><strong>Total Harga</strong><div class="price">Rp {{ number_format($total, 0, ',', '.') }}</div></div>
        <div><strong>DP ({{ $dp['persen'] }}%)</strong><div class="price">Rp {{ number_format($dp['jumlah_dp'], 0, ',', '.') }}</div></div>
        <div><strong>Sisa Pelunasan</strong><div class="muted">Rp {{ number_format($dp['sisa_bayar'], 0, ',', '.') }}</div></div>
    </dl>

    <div class="alert alert-success" style="margin-bottom:1rem">
        Semua slot di atas ditahan bersamaan. Bayar <strong>DP dalam {{ $batasJam }} jam</strong>, lalu admin verifikasi.
    </div>

    <form method="POST" action="{{ route('booking.store') }}" class="actions">
        @csrf
        @foreach($slots as $slot)
            <input type="hidden" name="id_jadwal[]" value="{{ $slot->id_jadwal }}">
        @endforeach
        <button type="submit" class="btn">Buat Booking & Bayar DP</button>
        <a href="{{ route('lapangan.show', $awal->id_lapangan) }}" class="btn btn-ghost">Batal</a>
    </form>
</div>
@endsection
