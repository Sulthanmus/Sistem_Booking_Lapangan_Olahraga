@extends('layouts.app')

@section('title', 'Hubungi Admin')

@section('content')
<div class="toolbar">
    <div>
        <h1 class="page-title">Hubungi Admin</h1>
        <p class="muted">Untuk sewa lebih dari {{ config('pembayaran.max_jam_booking') }} jam atau sewa harian, chat langsung di sini.</p>
    </div>
</div>

<div class="grid grid-2">
    <div class="panel">
        <h2 style="margin-top:0">Contact person</h2>
        <dl class="pay-detail">
            <div><dt>Nama</dt><dd>{{ config('kontak.nama') }}</dd></div>
            <div><dt>Peran</dt><dd>{{ config('kontak.peran') }}</dd></div>
            <div><dt>Telepon</dt><dd><a href="tel:{{ config('kontak.telepon') }}">{{ config('kontak.telepon') }}</a></dd></div>
        </dl>
        <div class="actions" style="margin-top:1rem">
            <a class="btn btn-ghost" target="_blank" rel="noopener"
               href="https://wa.me/{{ config('kontak.whatsapp') }}?text={{ urlencode('Halo admin, saya ingin sewa lapangan lebih dari 4 jam / harian.') }}">
                WhatsApp
            </a>
        </div>
        <p class="muted" style="margin-bottom:0">Balasan resmi tetap lewat chat di samping, supaya riwayatnya tersimpan.</p>
    </div>

    <div class="panel">
        <h2 style="margin-top:0">Chat dengan admin</h2>
        @include('chat.partials.thread')

        <form method="POST" action="{{ route('chat.kirim') }}" class="chat-form">
            @csrf
            <label>Pesan
                <textarea name="isi" rows="3" required maxlength="1000" placeholder="Contoh: saya ingin sewa futsal harian tanggal 12 Des">{{ old('isi', $draft) }}</textarea>
            </label>
            <button class="btn" type="submit">Kirim</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const thread = document.getElementById('chat-thread');
if (thread) thread.scrollTop = thread.scrollHeight;
</script>
@endpush
