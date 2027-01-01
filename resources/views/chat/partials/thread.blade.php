<div class="chat-thread" id="chat-thread">
    @forelse($percakapan->pesan as $pesan)
        @php $milikSaya = $pesan->id_pengirim === auth()->id(); @endphp
        <div class="chat-row {{ $milikSaya ? 'is-mine' : 'is-theirs' }}">
            <div class="chat-bubble">
                <div class="chat-meta">
                    {{ $pesan->pengirim->nama }}
                    · {{ $pesan->created_at->format('d/m H:i') }}
                </div>
                <div>{{ $pesan->isi }}</div>
            </div>
        </div>
    @empty
        <p class="muted">Belum ada pesan. Tulis kebutuhan sewa di bawah, admin akan membalas di percakapan ini.</p>
    @endforelse
</div>
