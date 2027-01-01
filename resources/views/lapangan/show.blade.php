@extends('layouts.app')

@section('title', $lapangan->nama_lapangan)

@section('content')
@php
    $jadwalByDate = $jadwals->groupBy(fn ($j) => $j->tanggal->format('Y-m-d'));
    $dates = $jadwalByDate->keys()->values();
@endphp

<div class="toolbar">
    <div>
        <p class="muted"><a href="{{ route('lapangan.index') }}">&larr; Kembali</a></p>
        <h1 class="page-title">{{ $lapangan->nama_lapangan }}</h1>
        <p class="muted">{{ $lapangan->jenis_lapangan }} · {{ $lapangan->lokasi }}</p>
    </div>
    <p class="price" style="font-size:1.3rem">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam</p>
</div>

<div class="grid grid-2">
    <div class="panel">
        <div class="card-media" style="border-radius:12px;margin-bottom:1rem">
            @if($lapangan->foto)
                <img src="{{ \App\Support\MediaStorage::url($lapangan->foto) }}" alt="{{ $lapangan->nama_lapangan }}" style="border-radius:12px">
            @else
                {{ $lapangan->jenis_lapangan }}
            @endif
        </div>
        <h3>Deskripsi</h3>
        <p class="muted">{{ $lapangan->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
        <h3 style="margin-top:1rem">Fasilitas</h3>
        <p class="muted">{{ $lapangan->fasilitas ?: '—' }}</p>
    </div>

    <div class="panel">
        <h2 style="margin-top:0">Jadwal Tersedia</h2>

        @if($dates->isEmpty())
            <p class="muted">Belum ada jadwal ke depan.</p>
        @else
            <p class="muted" style="margin-top:0">Pilih tanggal, klik jam mulai lalu jam akhir. Booking sendiri maksimal {{ config('pembayaran.max_jam_booking', 4) }} jam. Lebih dari itu atau sewa harian, chat admin.</p>

            <div class="date-tabs" role="tablist" aria-label="Pilih tanggal">
                @foreach($dates as $i => $dateKey)
                    @php $label = \Carbon\Carbon::parse($dateKey)->translatedFormat('D, d M'); @endphp
                    <button
                        type="button"
                        class="date-tab {{ $i === 0 ? 'is-active' : '' }}"
                        data-date="{{ $dateKey }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @foreach($jadwalByDate as $dateKey => $items)
                <div
                    class="slot-day {{ $loop->first ? 'is-active' : '' }}"
                    data-date-panel="{{ $dateKey }}"
                    @if(!$loop->first) hidden @endif
                >
                    <div class="slot-grid">
                        @foreach($items as $jadwal)
                            @if($jadwal->status === 'tersedia')
                                <button
                                    type="button"
                                    class="slot-chip js-slot"
                                    data-slot
                                    data-available="1"
                                    data-id="{{ $jadwal->id_jadwal }}"
                                    data-mulai="{{ substr($jadwal->jam_mulai, 0, 5) }}"
                                    data-selesai="{{ substr($jadwal->jam_selesai, 0, 5) }}"
                                >
                                    {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                                </button>
                            @else
                                <span
                                    class="slot-chip is-booked"
                                    data-slot
                                    data-available="0"
                                    data-mulai="{{ substr($jadwal->jam_mulai, 0, 5) }}"
                                    data-selesai="{{ substr($jadwal->jam_selesai, 0, 5) }}"
                                    title="Sudah dibooking"
                                >
                                    {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="contact-box">
                <strong>Sewa &gt; {{ config('pembayaran.max_jam_booking', 4) }} jam atau harian?</strong>
                <p class="muted" style="margin:0.35rem 0 0.75rem">Hubungi {{ config('kontak.nama') }} ({{ config('kontak.telepon') }}). Pesan masuk ke admin dan bisa dibalas di sistem.</p>
                <a class="btn btn-sm" id="chat-lebih" href="{{ route('chat', ['topik' => 'Saya ingin sewa '.$lapangan->nama_lapangan.' lebih dari 4 jam / harian pada tanggal ']) }}">Chat admin</a>
            </div>

            <div class="book-bar" id="book-bar" hidden>
                <div>
                    <strong id="book-summary">Belum ada jam dipilih</strong>
                    <div class="muted" id="book-price"></div>
                    <div class="muted" id="book-hint"></div>
                </div>
                <form method="GET" action="{{ route('booking.create') }}" id="book-form">
                    <div id="book-inputs"></div>
                    <button class="btn" type="submit" id="book-submit" disabled>Lanjut Booking</button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
const hargaPerJam = {{ (float) $lapangan->harga_per_jam }};
const maxJam = {{ (int) config('pembayaran.max_jam_booking', 4) }};
const chatLink = document.getElementById('chat-lebih');
const bar = document.getElementById('book-bar');
const summary = document.getElementById('book-summary');
const price = document.getElementById('book-price');
const hint = document.getElementById('book-hint');
const inputs = document.getElementById('book-inputs');
const submit = document.getElementById('book-submit');
let selectedIds = [];

function rupiah(n) {
    return 'Rp ' + Math.round(n).toLocaleString('id-ID');
}

function durasiJam(el) {
    const [sh, sm] = el.dataset.mulai.split(':').map(Number);
    const [eh, em] = el.dataset.selesai.split(':').map(Number);
    return Math.max(((eh * 60 + em) - (sh * 60 + sm)) / 60, 0.5);
}

function formatJam(jam) {
    const label = Math.abs(jam - Math.round(jam)) < 0.01 ? String(Math.round(jam)) : jam.toFixed(1);
    return label + ' jam';
}

function clearSelection() {
    selectedIds = [];
    document.querySelectorAll('.js-slot.is-selected').forEach((el) => el.classList.remove('is-selected'));
    if (bar) bar.hidden = true;
    if (inputs) inputs.innerHTML = '';
    if (submit) submit.disabled = true;
}

function paint(range) {
    document.querySelectorAll('.js-slot.is-selected').forEach((el) => el.classList.remove('is-selected'));
    range.forEach((el) => el.classList.add('is-selected'));
    selectedIds = range.map((el) => el.dataset.id);
    const mulai = range[0].dataset.mulai;
    const selesai = range[range.length - 1].dataset.selesai;
    const jam = range.reduce((total, el) => total + durasiJam(el), 0);
    summary.textContent = formatJam(jam) + ' · ' + mulai + '–' + selesai;
    price.textContent = rupiah(hargaPerJam * jam);
    hint.textContent = jam === 1 ? 'Klik jam setelahnya untuk menambah durasi.' : 'Jam berurutan dalam satu booking.';
    inputs.innerHTML = selectedIds.map((id) => '<input type="hidden" name="id_jadwal[]" value="' + id + '">').join('');
    submit.disabled = false;
    bar.hidden = false;
}

function rangeBetween(all, from, to) {
    const start = Math.min(from, to);
    const end = Math.max(from, to);
    return all.slice(start, end + 1);
}

function isContinuous(range) {
    if (!range.length || range.some((el) => el.dataset.available !== '1')) return false;
    for (let i = 1; i < range.length; i++) {
        if (range[i - 1].dataset.selesai !== range[i].dataset.mulai) return false;
    }
    return true;
}

document.querySelectorAll('.js-slot').forEach((slot) => {
    slot.addEventListener('click', () => {
        const panel = slot.closest('.slot-day');
        const all = [...panel.querySelectorAll('[data-slot]')];
        const idx = all.indexOf(slot);

        const selected = [...panel.querySelectorAll('.js-slot.is-selected')];
        if (!selected.length) {
            paint([slot]);
            return;
        }

        const indexes = selected.map((el) => all.indexOf(el));
        indexes.push(idx);
        const range = rangeBetween(all, Math.min(...indexes), Math.max(...indexes));
        if (!isContinuous(range)) {
            paint([slot]);
            hint.textContent = 'Yang tadi tidak berurutan, pilihan direset ke jam ini.';
            return;
        }

        const totalJam = range.reduce((total, el) => total + durasiJam(el), 0);
        if (totalJam > maxJam) {
            if (bar) bar.hidden = false;
            hint.textContent = 'Booking sendiri maksimal ' + maxJam + ' jam. Untuk lebih lama atau harian, chat admin.';
            if (submit) submit.disabled = true;
            if (chatLink) chatLink.classList.add('btn-accent');
            return;
        }

        paint(range);
    });
});

document.querySelectorAll('.date-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
        const date = tab.dataset.date;
        clearSelection();

        document.querySelectorAll('.date-tab').forEach((t) => {
            t.classList.toggle('is-active', t === tab);
            t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
        });

        document.querySelectorAll('.slot-day').forEach((panel) => {
            const match = panel.dataset.datePanel === date;
            panel.classList.toggle('is-active', match);
            panel.hidden = !match;
        });
    });
});
</script>
@endpush
