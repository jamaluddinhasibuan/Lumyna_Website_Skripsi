@extends('layouts.app')
@section('title', 'Distribusi Masuk')

@section('content')
<div class="page-head">
    <div>
        <h1>Distribusi Masuk</h1>
        <p>{{ $mitra->nama ?? 'Akun belum terhubung ke data masjid/musala' }}</p>
    </div>
    <div class="actions">
        <a href="{{ route('scan') }}" class="btn btn-primary"><x-icon name="scan" /> Pindai QR Code</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Kode</th><th>Barang</th><th>Tanggal</th><th>Status</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($items as $d)
                <tr>
                    <td class="mono cell-title">{{ $d->kode }}</td>
                    <td>@foreach ($d->items as $it)<span class="chip" style="margin:2px">{{ $it->jenisBarang->nama }} × {{ $it->jumlah }}</span>@endforeach</td>
                    <td class="nowrap">{{ $d->tanggal_distribusi->translatedFormat('d M Y') }}</td>
                    <td><x-status :status="$d->status" /></td>
                    <td class="right">
                        @if ($d->status === 'dikirim')
                            <a class="btn btn-green btn-sm" href="{{ $d->urlKonfirmasi() }}"><x-icon name="check" size="sm" /> Konfirmasi</a>
                        @else
                            <a class="btn btn-soft btn-sm" href="{{ $d->urlKonfirmasi() }}"><x-icon name="eye" size="sm" /> Lacak</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty"><div class="ic"><x-icon name="package-check" /></div>Belum ada distribusi untuk lembaga Anda.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
