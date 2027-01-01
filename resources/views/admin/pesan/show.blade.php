@extends('layouts.app')

@section('title', 'Balas Pesan')

@section('content')
<div class="toolbar">
    <div>
        <p class="muted"><a href="{{ route('admin.pesan.index') }}">&larr; Semua pesan</a></p>
        <h1 class="page-title">{{ $percakapan->user->nama }}</h1>
        <p class="muted">{{ $percakapan->user->email }} · {{ $percakapan->user->no_telepon ?: 'tanpa nomor' }}</p>
    </div>
</div>

<div class="panel" style="max-width:760px">
    @include('chat.partials.thread')

    <form method="POST" action="{{ route('admin.pesan.kirim', $percakapan) }}" class="chat-form">
        @csrf
        <label>Balasan
            <textarea name="isi" rows="3" required maxlength="1000" placeholder="Tulis balasan untuk pelanggan">{{ old('isi') }}</textarea>
        </label>
        <button class="btn" type="submit">Kirim balasan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
const thread = document.getElementById('chat-thread');
if (thread) thread.scrollTop = thread.scrollHeight;
</script>
@endpush
