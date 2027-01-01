@extends('layouts.app')

@section('title', 'Pesan Pelanggan')

@section('content')
<div class="toolbar">
    <div>
        <h1 class="page-title">Pesan Pelanggan</h1>
        <p class="muted">Permintaan sewa lebih dari 4 jam atau harian. Buka percakapan untuk membalas.</p>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Pesan terakhir</th>
                <th>Waktu</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($percakapan as $item)
                <tr>
                    <td>
                        {{ $item->user->nama }}
                        @if($item->belum_dibaca > 0)
                            <span class="nav-badge">{{ $item->belum_dibaca }}</span>
                        @endif
                        <div class="muted">{{ $item->user->no_telepon ?: $item->user->email }}</div>
                    </td>
                    <td>{{ $item->pesanTerakhir?->isi ? \Illuminate\Support\Str::limit($item->pesanTerakhir->isi, 80) : '—' }}</td>
                    <td>{{ optional($item->pesanTerakhir?->created_at ?? $item->updated_at)->format('d/m/Y H:i') }}</td>
                    <td><a class="btn btn-sm" href="{{ route('admin.pesan.show', $item) }}">Buka</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada pesan dari pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $percakapan->links() }}</div>
@endsection
