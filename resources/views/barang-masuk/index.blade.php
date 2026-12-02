@extends('layouts.app')
@section('title', 'Barang Masuk')

@section('content')
<div class="page-head">
    <div>
        <h1>Barang Masuk</h1>
        <p>Pencatatan perlengkapan ibadah yang masuk, direkap per jenis barang</p>
    </div>
    <div class="actions">
        <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary"><x-icon name="plus" /> Catat Barang Masuk</a>
    </div>
</div>

{{-- Rekap per jenis --}}
<div class="grid g-4 mb" style="grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));">
    @foreach ($rekap as $r)
        @php $pct = $r->total_masuk ? round($r->stok / $r->total_masuk * 100) : 0; @endphp
        <a href="{{ route('barang-masuk.index', ['jenis' => $r->id]) }}" class="card rekap-card" style="color:inherit; {{ request('jenis') == $r->id ? 'border-color: var(--primary); box-shadow: 0 0 0 3px rgba(238,106,76,.12)' : '' }}">
            <div class="rekap-top">
                <span class="rekap-name">{{ $r->nama }}</span>
                <span class="cell-ic" style="width:32px;height:32px"><x-icon name="box" size="sm" /></span>
            </div>
            <div class="rekap-nums">
                <span>Masuk<b>{{ number_format($r->total_masuk) }}</b></span>
                <span>Keluar<b>{{ number_format($r->total_keluar) }}</b></span>
                <span class="right">Stok<b class="t-green">{{ number_format($r->stok) }}</b></span>
            </div>
            <div class="bar green"><span style="width: {{ $pct }}%"></span></div>
            <div class="small muted">{{ $r->jumlah_transaksi }} pencatatan · {{ $r->satuan }}</div>
        </a>
    @endforeach
</div>

<div class="card">
    <form class="toolbar" method="GET">
        <div class="search"><x-icon name="search" size="sm" /><input class="input" name="cari" value="{{ request('cari') }}" placeholder="Cari kode, sumber, keterangan..."></div>
        <select class="select" name="jenis" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            @foreach ($jenisList as $j)
                <option value="{{ $j->id }}" @selected(request('jenis') == $j->id)>{{ $j->nama }}</option>
            @endforeach
        </select>
        <input type="date" class="input" name="dari" value="{{ request('dari') }}" title="Dari tanggal">
        <span class="muted">–</span>
        <input type="date" class="input" name="sampai" value="{{ request('sampai') }}" title="Sampai tanggal">
        <button class="btn btn-soft" type="submit">Terapkan</button>
        @if (request()->hasAny(['cari', 'jenis', 'dari', 'sampai']))
            <a class="btn btn-soft" href="{{ route('barang-masuk.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th><span class="th"><x-icon name="file" size="sm" /> Kode</span></th>
                <th><span class="th"><x-icon name="tag" size="sm" /> Jenis Barang</span></th>
                <th><span class="th"><x-icon name="users" size="sm" /> Sumber</span></th>
                <th class="right">Jumlah</th>
                <th><span class="th"><x-icon name="calendar" size="sm" /> Tanggal</span></th>
                <th>Keterangan</th>
                <th class="right">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($items as $bm)
                <tr>
                    <td class="mono nowrap">{{ $bm->kode }}</td>
                    <td><div class="cell-main"><span class="cell-ic"><x-icon name="box" size="sm" /></span><span class="cell-title">{{ $bm->jenisBarang->nama }}</span></div></td>
                    <td><div class="cell-title" style="font-weight:600">{{ $bm->mitra->nama }}</div><div class="cell-sub">{{ $bm->mitra->kategori }}</div></td>
                    <td class="right nowrap"><span class="qty">{{ $bm->jumlah }}</span> <span class="small muted">{{ $bm->jenisBarang->satuan }}</span></td>
                    <td class="nowrap"><x-icon name="calendar" size="sm" class="muted" /> {{ $bm->tanggal_masuk->translatedFormat('d M Y') }}</td>
                    <td class="muted" style="max-width:240px">{{ \Illuminate\Support\Str::limit($bm->keterangan, 40) ?: '—' }}</td>
                    <td>
                        <div class="row-actions">
                            <a class="icon-btn" href="{{ route('barang-masuk.edit', $bm) }}" title="Ubah"><x-icon name="edit" size="sm" /></a>
                            <form method="POST" action="{{ route('barang-masuk.destroy', $bm) }}" data-confirm="Hapus data barang masuk {{ $bm->kode }}?">
                                @csrf @method('DELETE')
                                <button class="icon-btn red" title="Hapus"><x-icon name="trash" size="sm" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty"><div class="ic"><x-icon name="inbox" /></div>Belum ada data barang masuk.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pager', ['p' => $items])
</div>
@endsection
