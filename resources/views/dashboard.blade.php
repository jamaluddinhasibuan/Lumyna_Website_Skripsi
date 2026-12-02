@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $aktif = ($statusCount['disiapkan'] ?? 0) + ($statusCount['dikirim'] ?? 0);
    $warna = ['disiapkan' => '#94a3b8', 'dikirim' => '#3b82f6', 'diterima' => '#10b981', 'bermasalah' => '#ef4444'];
    $total = max(1, $totalDistribusi);
    $acc = 0; $stops = [];
    foreach ($warna as $s => $c) {
        $v = ($statusCount[$s] ?? 0) / $total * 100;
        $stops[] = "$c {$acc}% ".($acc + $v)."%";
        $acc += $v;
    }
@endphp

<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan barang masuk dan distribusi perlengkapan ibadah</p>
    </div>
    <div class="actions">
        <span class="btn btn-light" style="cursor:default"><x-icon name="calendar" size="sm" class="t-primary" /> {{ now()->translatedFormat('l, j F Y') }}</span>
    </div>
</div>

<div class="grid g-4 mb">
    <div class="card stat">
        <div>
            <div class="label">Total Barang Masuk</div>
            <div class="value">{{ number_format($totalMasuk) }}</div>
            <div class="hint t-primary"><x-icon name="trend" size="sm" /> {{ $totalTransaksiMasuk }} kali pencatatan</div>
        </div>
        <div class="icon bg-primary"><x-icon name="inbox" /></div>
    </div>
    <div class="card stat">
        <div>
            <div class="label">Stok Tersedia</div>
            <div class="value t-green">{{ number_format($totalStok) }}</div>
            <div class="hint">{{ $rekap->count() }} jenis barang</div>
        </div>
        <div class="icon bg-green"><x-icon name="box" /></div>
    </div>
    <div class="card stat">
        <div>
            <div class="label">Distribusi Aktif</div>
            <div class="value t-blue">{{ $aktif }}</div>
            <div class="hint">
                <span class="badge b-disiapkan">{{ $statusCount['disiapkan'] ?? 0 }} disiapkan</span>
                <span class="badge b-dikirim">{{ $statusCount['dikirim'] ?? 0 }} dikirim</span>
            </div>
        </div>
        <div class="icon bg-blue"><x-icon name="truck" /></div>
    </div>
    <div class="card stat">
        <div>
            <div class="label">Konfirmasi Penerima</div>
            <div class="value">{{ ($statusCount['diterima'] ?? 0) + ($statusCount['bermasalah'] ?? 0) }}</div>
            <div class="hint">
                <span class="badge b-diterima">{{ $statusCount['diterima'] ?? 0 }} diterima</span>
                <span class="badge b-bermasalah">{{ $statusCount['bermasalah'] ?? 0 }} bermasalah</span>
            </div>
        </div>
        <div class="icon bg-amber"><x-icon name="package-check" /></div>
    </div>
</div>

<div class="grid g-main mb">
    <div class="card">
        <div class="card-head">
            <h3>Rekap Barang Masuk per Jenis</h3>
            <a class="more" href="{{ route('barang-masuk.index') }}">Lihat Semua →</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Jenis Barang</th><th class="right">Masuk</th><th class="right">Disalurkan</th><th class="right">Stok</th><th style="width:28%">Tersalurkan</th></tr></thead>
                <tbody>
                @forelse ($rekap as $r)
                    @php $pct = $r->total_masuk ? round($r->total_keluar / $r->total_masuk * 100) : 0; @endphp
                    <tr>
                        <td><div class="cell-main"><span class="cell-ic"><x-icon name="box" size="sm" /></span><div><div class="cell-title">{{ $r->nama }}</div><div class="cell-sub">satuan: {{ $r->satuan }}</div></div></div></td>
                        <td class="right"><b>{{ number_format($r->total_masuk) }}</b></td>
                        <td class="right">{{ number_format($r->total_keluar) }}</td>
                        <td class="right"><span class="qty {{ $r->stok > 0 ? 't-green' : 'muted' }}">{{ number_format($r->stok) }}</span></td>
                        <td><div class="bar"><span style="width: {{ $pct }}%"></span></div><div class="small muted" style="margin-top:4px">{{ $pct }}%</div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada jenis barang.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Status Distribusi</h3><a class="more" href="{{ route('distribusi.index') }}">Lihat Semua →</a></div>
        <div class="card-pad">
            <div class="donut-wrap">
                <div style="width:170px;height:170px;border-radius:50%;background:conic-gradient({{ $totalDistribusi ? implode(',', $stops) : '#eef0f3 0 100%' }});display:grid;place-items:center">
                    <div style="width:112px;height:112px;border-radius:50%;background:#fff;display:grid;place-items:center;text-align:center">
                        <div><div style="font-size:28px;font-weight:800;line-height:1">{{ $totalDistribusi }}</div><div class="small muted">distribusi</div></div>
                    </div>
                </div>
                <div class="legend">
                    @foreach ($warna as $s => $c)
                        <div><span><i style="background:{{ $c }}"></i>{{ \App\Models\Distribusi::STATUS[$s] }}</span><b>{{ $statusCount[$s] ?? 0 }}</b></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid g-main">
    <div class="card">
        <div class="card-head"><h3>Distribusi Terbaru</h3><a class="btn btn-primary btn-sm" href="{{ route('distribusi.create') }}"><x-icon name="plus" size="sm" /> Buat Distribusi</a></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Kode</th><th>Penerima</th><th class="right">Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($distribusiTerbaru as $d)
                    <tr onclick="location.href='{{ route('distribusi.show', $d) }}'" style="cursor:pointer">
                        <td><div class="cell-title mono">{{ $d->kode }}</div><div class="cell-sub">{{ $d->tanggal_distribusi->translatedFormat('d M Y') }}</div></td>
                        <td>{{ $d->mitra->nama }}</td>
                        <td class="right"><span class="qty">{{ $d->totalBarang() }}</span></td>
                        <td><x-status :status="$d->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty"><div class="ic"><x-icon name="truck" /></div>Belum ada distribusi.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Aktivitas Terbaru</h3><a class="more" href="{{ route('riwayat.index') }}">Riwayat →</a></div>
        <div class="card-pad">
            @if ($aktivitas->isEmpty())
                <div class="empty">Belum ada aktivitas.</div>
            @else
            <div class="timeline">
                @foreach ($aktivitas as $a)
                    <div class="tl-item">
                        <span class="tl-dot {{ $a->getProperty('status_baru') }}"></span>
                        <div class="tl-title">{{ $a->description }}</div>
                        <div class="tl-meta">
                            @if ($a->subject)<a href="{{ route('distribusi.show', $a->subject) }}" class="mono">{{ $a->subject->kode }}</a> · @endif
                            {{ $a->created_at->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
