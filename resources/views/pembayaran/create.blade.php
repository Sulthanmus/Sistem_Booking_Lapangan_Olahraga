@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
@php
    $info = config('pembayaran');
    $metodeAwal = old('metode_pembayaran', $pembayaran->metode_pembayaran ?? 'transfer_bank');
    $labelJenis = $jenis === 'pelunasan' ? 'Pelunasan' : 'DP';
@endphp

<div class="panel" style="max-width:720px">
    <h1 class="page-title">Pembayaran {{ $labelJenis }}</h1>
    <p class="muted">
        Kode: <strong>{{ $booking->kode_booking }}</strong>
    </p>

    <div class="pay-summary">
        <div><span class="muted">Total</span><strong>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</strong></div>
        <div><span class="muted">DP ({{ config('pembayaran.dp_persen') }}%)</span><strong>Rp {{ number_format($booking->jumlah_dp, 0, ',', '.') }}</strong></div>
        <div><span class="muted">Sisa</span><strong>Rp {{ number_format($booking->sisa_bayar, 0, ',', '.') }}</strong></div>
        <div><span class="muted">Bayar sekarang</span><strong class="price">Rp {{ number_format($jumlah, 0, ',', '.') }}</strong></div>
    </div>

    @if($pembayaran && $pembayaran->status_pembayaran === 'ditolak')
        <div class="alert alert-error">
            Pembayaran sebelumnya <strong>ditolak</strong>.
            @if($pembayaran->alasan_tolak)
                <div>Alasan: {{ $pembayaran->alasan_tolak }}</div>
            @endif
            Silakan bayar ulang lalu unggah bukti yang valid.
        </div>
    @endif

    <ol class="pay-steps">
        <li>Pilih metode pembayaran</li>
        <li>Bayar tepat <strong>Rp {{ number_format($jumlah, 0, ',', '.') }}</strong> ({{ $labelJenis }})</li>
        <li>Unggah bukti — admin akan verifikasi; bukti palsu/salah akan ditolak</li>
    </ol>

    <form method="POST" action="{{ route('pembayaran.store', $booking) }}" enctype="multipart/form-data" class="form form-wide" style="margin-top:1rem">
        @csrf
        <input type="hidden" name="jenis" value="{{ $jenis }}">

        <label>Metode Pembayaran
            <select name="metode_pembayaran" id="metode_pembayaran" required>
                <option value="transfer_bank" @selected($metodeAwal === 'transfer_bank')>Transfer Bank</option>
                <option value="e_wallet" @selected($metodeAwal === 'e_wallet')>E-Wallet</option>
                <option value="qris" @selected($metodeAwal === 'qris')>QRIS</option>
            </select>
        </label>

        <div class="pay-box" data-method="transfer_bank" @if($metodeAwal !== 'transfer_bank') hidden @endif>
            <h3>Transfer Bank</h3>
            <p class="muted">Transfer tepat sejumlah {{ strtolower($labelJenis) }} ke rekening berikut:</p>
            <dl class="pay-detail">
                <div><dt>Bank</dt><dd>{{ $info['transfer_bank']['bank'] }}</dd></div>
                <div>
                    <dt>No. Rekening</dt>
                    <dd>
                        <strong id="norek">{{ $info['transfer_bank']['nomor_rekening'] }}</strong>
                        <button type="button" class="btn btn-ghost btn-sm" data-copy="#norek">Salin</button>
                    </dd>
                </div>
                <div><dt>Atas Nama</dt><dd>{{ $info['transfer_bank']['atas_nama'] }}</dd></div>
                <div><dt>Jumlah</dt><dd class="price">Rp {{ number_format($jumlah, 0, ',', '.') }}</dd></div>
            </dl>
        </div>

        <div class="pay-box" data-method="e_wallet" @if($metodeAwal !== 'e_wallet') hidden @endif>
            <h3>E-Wallet</h3>
            <p class="muted">Kirim pembayaran ke nomor e-wallet berikut:</p>
            <dl class="pay-detail">
                <div><dt>Jenis</dt><dd>{{ $info['e_wallet']['jenis'] }}</dd></div>
                <div>
                    <dt>Nomor</dt>
                    <dd>
                        <strong id="ewallet">{{ $info['e_wallet']['nomor'] }}</strong>
                        <button type="button" class="btn btn-ghost btn-sm" data-copy="#ewallet">Salin</button>
                    </dd>
                </div>
                <div><dt>Atas Nama</dt><dd>{{ $info['e_wallet']['atas_nama'] }}</dd></div>
                <div><dt>Jumlah</dt><dd class="price">Rp {{ number_format($jumlah, 0, ',', '.') }}</dd></div>
            </dl>
        </div>

        <div class="pay-box" data-method="qris" @if($metodeAwal !== 'qris') hidden @endif>
            <h3>QRIS</h3>
            <p class="muted">{{ $info['qris']['catatan'] }}</p>
            <div class="qris-wrap">
                <img src="{{ asset($info['qris']['gambar']) }}" alt="Kode QRIS" class="qris-img">
            </div>
            <p class="muted" style="text-align:center;margin-top:0.5rem">
                Merchant: <strong>{{ $info['qris']['merchant'] }}</strong><br>
                Bayar: <strong class="price">Rp {{ number_format($jumlah, 0, ',', '.') }}</strong>
            </p>
        </div>

        <div class="pay-upload">
            <h3>Unggah Bukti {{ $labelJenis }}</h3>
            <p class="muted">Pastikan nominal di bukti sesuai. Bukti tidak valid akan ditolak admin.</p>
            <label>Bukti Pembayaran (gambar)
                <input type="file" name="bukti_pembayaran" accept="image/*" required>
            </label>
        </div>

        <div class="actions">
            <button class="btn" type="submit">Kirim Bukti {{ $labelJenis }}</button>
            <a class="btn btn-ghost" href="{{ route('booking.show', $booking) }}">Kembali</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const select = document.getElementById('metode_pembayaran');
const boxes = document.querySelectorAll('.pay-box');

function syncMethod() {
    const value = select.value;
    boxes.forEach((box) => {
        box.hidden = box.dataset.method !== value;
    });
}

select.addEventListener('change', syncMethod);
syncMethod();

document.querySelectorAll('[data-copy]').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const el = document.querySelector(btn.dataset.copy);
        if (!el) return;
        try {
            await navigator.clipboard.writeText(el.textContent.trim());
            const old = btn.textContent;
            btn.textContent = 'Disalin';
            setTimeout(() => btn.textContent = old, 1200);
        } catch (e) {
            alert('Gagal menyalin. Salin manual: ' + el.textContent.trim());
        }
    });
});
</script>
@endpush
