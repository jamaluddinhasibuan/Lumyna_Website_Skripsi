@extends('layouts.app')
@section('title', 'Distribusi '.$d->kode)

@section('content')
<a href="{{ route('distribusi.index') }}" class="back"><x-icon name="arrow-left" size="sm" /> Kembali ke Distribusi</a>
<div class="page-head">
    <div>
        <h1 style="display:flex;gap:12px;align-items:center;flex-wrap:wrap"><span class="mono" style="font-size:24px">{{ $d->kode }}</span> <x-status :status="$d->status" /></h1>
        <p>Distribusi ke {{ $d->mitra->nama }} · {{ $d->tanggal_distribusi->translatedFormat('d F Y') }}</p>
    </div>
    <div class="actions">
        @if ($d->status === 'disiapkan')
            <a href="{{ route('distribusi.edit', $d) }}" class="btn btn-light"><x-icon name="edit" size="sm" /> Ubah</a>
            <form method="POST" action="{{ route('distribusi.destroy', $d) }}" data-confirm="Hapus distribusi {{ $d->kode }}? Stok akan dikembalikan.">
                @csrf @method('DELETE')
                <button class="btn btn-red"><x-icon name="trash" size="sm" /> Hapus</button>
            </form>
            <form method="POST" action="{{ route('distribusi.kirim', $d) }}" data-confirm="Tandai distribusi ini sebagai DIKIRIM?">
                @csrf
                <button class="btn btn-blue"><x-icon name="send" size="sm" /> Tandai Dikirim</button>
            </form>
        @endif
    </div>
</div>

<div class="grid g-main">
    <div>
        <div class="card card-pad mb">
            @include('partials.steps', ['d' => $d])
        </div>

        @if ($d->status === 'bermasalah')
            <div class="alert alert-error"><x-icon name="alert" />
                <div><div>Penerima melaporkan barang tidak sesuai ({{ $d->nama_pengonfirmasi }}, {{ $d->dikonfirmasi_at->translatedFormat('d M Y H:i') }}):</div>
                <div style="font-weight:400;margin-top:4px">“{{ $d->catatan_penerima }}”</div>
                <div class="small" style="font-weight:400;margin-top:6px;opacity:.85">Tindak lanjut distribusi bermasalah dilakukan di luar sistem.</div></div>
            </div>
        @elseif ($d->status === 'diterima')
            <div class="alert alert-success"><x-icon name="check-circle" /><div>Diterima dan dikonfirmasi oleh <b>{{ $d->nama_pengonfirmasi }}</b> pada {{ $d->dikonfirmasi_at->translatedFormat('d M Y, H:i') }} WIB.</div></div>
        @elseif ($d->status === 'dikirim')
            <div class="alert alert-info"><x-icon name="truck" /><div>Barang sedang dikirim. Menunggu penerima memindai QR Code dan mengonfirmasi penerimaan.</div></div>
        @else
            <div class="alert alert-warn"><x-icon name="info" /><div>Barang masih disiapkan. Penerima belum dapat mengonfirmasi sampai status diubah menjadi <b>Dikirim</b>.</div></div>
        @endif

        <div class="card mb">
            <div class="card-head"><h3>Informasi Distribusi</h3></div>
            <div class="card-pad">
                <dl class="dl">
                    <dt>Penerima</dt><dd>{{ $d->mitra->nama }} <span class="chip">{{ $d->mitra->kategori }}</span></dd>
                    <dt>Penanggung jawab</dt><dd>{{ $d->mitra->penanggung_jawab ?: '—' }} {{ $d->mitra->telepon ? '· '.$d->mitra->telepon : '' }}</dd>
                    <dt>Alamat</dt><dd>{{ $d->mitra->alamat ?: '—' }} {{ $d->mitra->kota }}</dd>
                    <dt>Tanggal distribusi</dt><dd>{{ $d->tanggal_distribusi->translatedFormat('l, d F Y') }}</dd>
                    <dt>Dikirim</dt><dd>{{ $d->dikirim_at ? $d->dikirim_at->translatedFormat('d M Y, H:i').' WIB' : '—' }}</dd>
                    <dt>Dicatat oleh</dt><dd>{{ $d->user->name ?? '—' }}</dd>
                    <dt>Catatan</dt><dd>{{ $d->catatan ?: '—' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card mb">
            <div class="card-head"><h3>Barang Disalurkan</h3><span class="badge b-primary">Total {{ $d->totalBarang() }}</span></div>
            <table class="table">
                <thead><tr><th>Jenis Barang</th><th class="right">Jumlah</th></tr></thead>
                <tbody>
                @foreach ($d->items as $it)
                    <tr><td><div class="cell-main"><span class="cell-ic"><x-icon name="box" size="sm" /></span><span class="cell-title">{{ $it->jenisBarang->nama }}</span></div></td><td class="right"><span class="qty">{{ $it->jumlah }}</span> <span class="small muted">{{ $it->jenisBarang->satuan }}</span></td></tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <div class="card-head"><h3>Riwayat Pelacakan</h3><span class="small muted">dicatat otomatis (activity log)</span></div>
            <div class="card-pad">@include('partials.timeline', ['riwayat' => $riwayat, 'showCauser' => true])</div>
        </div>
    </div>

    <div style="align-self:start;position:sticky;top:calc(var(--topbar) + 20px)">
        <div class="card card-pad">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                <h3 style="font-size:15.5px">QR Code Distribusi</h3>
                <span class="chip">{{ \App\Services\QrCodeService::LIBRARIES[\App\Services\QrCodeService::aktif()] }}</span>
            </div>
            <div class="qr-box">{!! $qrSvg !!}</div>
            <p class="small muted center" style="margin:10px 0 14px">Identitas unik distribusi. Penerima memindai QR ini untuk membuka halaman konfirmasi.</p>

            <label class="label small">Tautan konfirmasi</label>
            <div class="copy mb">
                <input class="input" id="link" value="{{ $d->urlKonfirmasi() }}" readonly onclick="this.select()">
                <button class="icon-btn" type="button" title="Salin" onclick="salin()"><x-icon name="copy" size="sm" /></button>
            </div>

            <div class="grid" style="gap:8px">
                <a href="{{ route('distribusi.label', $d) }}" target="_blank" class="btn btn-primary"><x-icon name="printer" size="sm" /> Cetak Label QR</a>
                <a href="{{ route('distribusi.qr', $d) }}" class="btn btn-light"><x-icon name="download" size="sm" /> Unduh PNG</a>
                <a href="https://wa.me/?text={{ urlencode('Assalamualaikum. Mohon konfirmasi penerimaan perlengkapan ibadah dari Lumyna ('.$d->kode.') melalui tautan berikut: '.$d->urlKonfirmasi()) }}" target="_blank" rel="noopener" class="btn btn-light"><x-icon name="send" size="sm" /> Bagikan via WhatsApp</a>
                <a href="{{ $d->urlKonfirmasi() }}" target="_blank" class="btn btn-soft btn-sm"><x-icon name="eye" size="sm" /> Lihat halaman penerima</a>
            </div>
            <p class="small muted" style="margin:12px 0 0">Token: <span class="mono">{{ $d->token }}</span></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function salin() {
    const el = document.getElementById('link');
    navigator.clipboard ? navigator.clipboard.writeText(el.value) : (el.select(), document.execCommand('copy'));
    el.style.borderColor = 'var(--green)'; setTimeout(() => el.style.borderColor = '', 1200);
}
</script>
@endpush
