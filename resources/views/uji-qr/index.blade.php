@extends('layouts.app')
@section('title', 'Uji Keterbacaan QR')

@php
    $kelas = fn ($p) => $p === null ? '' : ($p >= 90 ? 'good' : ($p >= 60 ? 'mid' : 'low'));
@endphp

@section('content')
<div class="page-head">
    <div>
        <h1>Uji Keterbacaan QR Code</h1>
        <p>Membandingkan Simple QrCode dan Endroid QrCode pada media, ukuran, dan perangkat berbeda</p>
    </div>
    <div class="actions">
        <a href="{{ route('uji-qr.cetak') }}" target="_blank" class="btn btn-light"><x-icon name="printer" size="sm" /> Cetak Lembar Uji</a>
    </div>
</div>

<div class="alert alert-info"><x-icon name="info" /><div>
    Keterbacaan (%) = jumlah pemindaian terbaca ÷ jumlah seluruh pemindaian × 100%.
    Library aktif saat ini: <b>{{ \App\Services\QrCodeService::LIBRARIES[$aktif] }}</b> (ubah lewat <span class="mono">QR_LIBRARY</span> di file <span class="mono">.env</span>).
</div></div>

<div class="grid g-2 mb">
    @foreach ($ringkasan as $lib => $r)
        <div class="card stat">
            <div>
                <div class="label">{{ $r['nama'] }}</div>
                <div class="value pct {{ $kelas($r['persen']) }}">{{ $r['persen'] !== null ? $r['persen'].'%' : '—' }}</div>
                <div class="hint">{{ $r['terbaca'] }} terbaca dari {{ $r['total'] }} pemindaian</div>
            </div>
            <div class="icon {{ $lib === 'simple' ? 'bg-primary' : 'bg-purple' }}"><x-icon name="qr" /></div>
        </div>
    @endforeach
</div>

<div class="card mb">
    <div class="card-head"><h3>Sampel QR Code (ukuran fisik pada layar)</h3><span class="small muted mono" style="max-width:100%;overflow:hidden;text-overflow:ellipsis">{{ $data }}</span></div>
    <div class="qr-compare" style="padding:8px 16px 16px">
        @foreach ($qr as $lib => $svg)
            <div>
                <div class="center" style="font-weight:800;margin-top:8px">{{ \App\Services\QrCodeService::LIBRARIES[$lib] }}</div>
                <div class="qr-sizes">
                    @foreach ($ukuranList as $u)
                        <figure>
                            <div style="width: {{ $u }}cm; height: {{ $u }}cm;">{!! $svg !!}</div>
                            <figcaption>{{ $u }} cm</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="grid g-main mb">
    <div class="card">
        <div class="card-head"><h3>Matriks Keterbacaan</h3></div>
        <div class="table-wrap">
            <table class="table matrix">
                <thead>
                <tr><th>Library / Media</th>@foreach ($ukuranList as $u)<th>{{ $u }} cm</th>@endforeach</tr>
                </thead>
                <tbody>
                @foreach ($matriks as $lib => $perMedia)
                    @foreach ($perMedia as $media => $perUkuran)
                        <tr>
                            <td><b>{{ \App\Services\QrCodeService::LIBRARIES[$lib] }}</b> <span class="chip">{{ ucfirst($media) }}</span></td>
                            @foreach ($perUkuran as $c)
                                @php $p = $c['total'] ? round($c['terbaca'] / $c['total'] * 100) : null; @endphp
                                <td>
                                    @if ($p === null) <span class="muted">—</span>
                                    @else <span class="pct {{ $kelas($p) }}">{{ $p }}%</span> <div class="small muted">{{ $c['terbaca'] }}/{{ $c['total'] }}</div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-pad" style="align-self:start">
        <h3 style="font-size:15.5px;margin-bottom:14px">Catat Hasil Pemindaian</h3>
        @if ($errors->any())<div class="error mb"><x-icon name="alert" size="sm" />{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('uji-qr.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field"><label>Library</label>
                    <select class="select" name="library">@foreach (\App\Services\QrCodeService::LIBRARIES as $k => $v)<option value="{{ $k }}" @selected(old('library') === $k)>{{ $v }}</option>@endforeach</select></div>
                <div class="field"><label>Media</label>
                    <select class="select" name="media"><option value="layar" @selected(old('media') === 'layar')>Layar</option><option value="kertas" @selected(old('media') === 'kertas')>Kertas cetak</option></select></div>
                <div class="field"><label>Ukuran</label>
                    <select class="select" name="ukuran_cm">@foreach ($ukuranList as $u)<option value="{{ $u }}" @selected(old('ukuran_cm') == $u)>{{ $u }} cm</option>@endforeach</select></div>
                <div class="field"><label>Perangkat HP</label>
                    <input class="input" name="perangkat" value="{{ old('perangkat') }}" placeholder="contoh: Samsung A15" required></div>
            </div>
            <div class="field"><label>Hasil</label>
                <div class="choice">
                    <input type="radio" name="terbaca" id="t1" value="1" checked><label for="t1" class="ok"><x-icon name="check" /> Terbaca</label>
                    <input type="radio" name="terbaca" id="t0" value="0"><label for="t0" class="bad"><x-icon name="x" /> Gagal</label>
                </div>
            </div>
            <div class="field"><label>Keterangan</label><input class="input" name="keterangan" placeholder="opsional: jarak, pencahayaan"></div>
            <button class="btn btn-primary btn-block"><x-icon name="plus" size="sm" /> Simpan Hasil</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Data Pemindaian</h3><span class="small muted">{{ $hasil->count() }} data</span></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Waktu</th><th>Library</th><th>Media</th><th>Ukuran</th><th>Perangkat</th><th>Hasil</th><th>Keterangan</th><th></th></tr></thead>
            <tbody>
            @forelse ($hasil as $h)
                <tr>
                    <td class="nowrap small">{{ $h->created_at->translatedFormat('d M Y H:i') }}</td>
                    <td>{{ \App\Services\QrCodeService::LIBRARIES[$h->library] }}</td>
                    <td>{{ ucfirst($h->media) }}</td>
                    <td>{{ $h->ukuran_cm }} cm</td>
                    <td>{{ $h->perangkat }}</td>
                    <td>{!! $h->terbaca ? '<span class="badge b-diterima">Terbaca</span>' : '<span class="badge b-bermasalah">Gagal</span>' !!}</td>
                    <td class="muted">{{ $h->keterangan ?: '—' }}</td>
                    <td><form method="POST" action="{{ route('uji-qr.destroy', $h) }}" data-confirm="Hapus data ini?">@csrf @method('DELETE')<button class="icon-btn red"><x-icon name="trash" size="sm" /></button></form></td>
                </tr>
            @empty
                <tr><td colspan="8"><div class="empty">Belum ada hasil pemindaian. Cetak lembar uji, pindai dengan beberapa HP, lalu catat hasilnya di sini.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
