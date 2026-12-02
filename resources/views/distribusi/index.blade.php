@extends('layouts.app')
@section('title', 'Distribusi')

@section('content')
<div class="page-head">
    <div>
        <h1>Distribusi</h1>
        <p>Penyaluran perlengkapan ibadah ke masjid & musala, setiap distribusi memiliki QR Code unik</p>
    </div>
    <div class="actions">
        <a href="{{ route('distribusi.create') }}" class="btn btn-primary"><x-icon name="plus" /> Buat Distribusi</a>
    </div>
</div>

<div class="card">
    <form class="toolbar" method="GET">
        <div class="seg">
            <a href="{{ route('distribusi.index', request()->except('status', 'page')) }}" class="{{ ! $status ? 'on' : '' }}">Semua <span class="n">{{ $statusCount->sum() }}</span></a>
            @foreach (\App\Models\Distribusi::STATUS as $k => $label)
                <a href="{{ route('distribusi.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="{{ $status === $k ? 'on' : '' }}">{{ $label }} <span class="n">{{ $statusCount[$k] ?? 0 }}</span></a>
            @endforeach
        </div>
        @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
        <div class="search"><x-icon name="search" size="sm" /><input class="input" name="cari" value="{{ request('cari') }}" placeholder="Cari kode atau penerima..."></div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th><span class="th"><x-icon name="qr" size="sm" /> Kode</span></th>
                <th><span class="th"><x-icon name="mosque" size="sm" /> Penerima</span></th>
                <th><span class="th"><x-icon name="box" size="sm" /> Barang</span></th>
                <th><span class="th"><x-icon name="calendar" size="sm" /> Tanggal</span></th>
                <th>Status</th>
                <th class="right">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($items as $d)
                <tr>
                    <td><a href="{{ route('distribusi.show', $d) }}" class="cell-title mono">{{ $d->kode }}</a></td>
                    <td><div class="cell-title" style="font-weight:600">{{ $d->mitra->nama }}</div><div class="cell-sub">{{ $d->mitra->kota }}</div></td>
                    <td>
                        @foreach ($d->items as $it)
                            <span class="chip" style="margin:2px 2px 2px 0">{{ $it->jenisBarang->nama }} × {{ $it->jumlah }}</span>
                        @endforeach
                    </td>
                    <td class="nowrap">{{ $d->tanggal_distribusi->translatedFormat('d M Y') }}</td>
                    <td><x-status :status="$d->status" /></td>
                    <td>
                        <div class="row-actions">
                            @if ($d->status === 'disiapkan')
                                <form method="POST" action="{{ route('distribusi.kirim', $d) }}" data-confirm="Tandai distribusi {{ $d->kode }} sebagai DIKIRIM?">
                                    @csrf <button class="btn btn-blue btn-sm" title="Tandai dikirim"><x-icon name="send" size="sm" /> Kirim</button>
                                </form>
                            @endif
                            <a class="icon-btn" href="{{ route('distribusi.show', $d) }}" title="Detail & QR"><x-icon name="qr" size="sm" /></a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty"><div class="ic"><x-icon name="truck" /></div>Belum ada distribusi{{ $status ? ' dengan status ini' : '' }}.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pager', ['p' => $items])
</div>
@endsection
