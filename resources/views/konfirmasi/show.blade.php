<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Konfirmasi Penerimaan {{ $d->kode }} · Lumyna</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<div class="public">
    <div class="public-head">
        <div class="inner">
            <div class="brand-row">
                <span style="background:#fff;border-radius:12px;padding:4px 8px;display:inline-flex"><x-logo :height="34" /></span>
                <x-status :status="$d->status" />
            </div>
            <h1>Konfirmasi Penerimaan Barang</h1>
            <p>Kode distribusi <b class="mono">{{ $d->kode }}</b></p>
        </div>
    </div>

    <div class="public-body">
        @if (session('success'))
            <div class="alert alert-success"><x-icon name="check-circle" /><div>{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
            <div class="alert alert-error"><x-icon name="alert" /><div>{{ session('error') }}</div></div>
        @endif

        <div class="card card-pad">
            @include('partials.steps', ['d' => $d])
        </div>

        <div class="card card-pad">
            <div class="small muted">Untuk</div>
            <div style="font-weight:800;font-size:18px">{{ $d->mitra->nama }}</div>
            <div class="small muted" style="margin-bottom:14px">{{ $d->mitra->alamat }} {{ $d->mitra->kota }}</div>
            <div class="label">Barang yang dikirim</div>
            <div class="items-list">
                @foreach ($d->items as $it)
                    <div><span>{{ $it->jenisBarang->nama }}</span><span>{{ $it->jumlah }} {{ $it->jenisBarang->satuan }}</span></div>
                @endforeach
            </div>
            <p class="small muted" style="margin:12px 0 0">Tanggal distribusi: {{ $d->tanggal_distribusi->translatedFormat('d F Y') }}</p>
        </div>

        {{-- Form konfirmasi hanya muncul saat status Dikirim --}}
        @if ($d->status === 'dikirim')
            <div class="card card-pad">
                <h3 style="font-size:16px;margin-bottom:4px">Apakah barang sudah diterima dengan baik?</h3>
                <p class="small muted" style="margin:0 0 14px">Periksa jenis dan jumlah barang sebelum mengonfirmasi.</p>
                @php $pilih = old('pilihan', $errors->has('catatan_penerima') ? 'bermasalah' : 'diterima'); @endphp
                <div class="choice mb">
                    <input type="radio" name="pilihan" id="p-ok" value="diterima" @checked($pilih === 'diterima') onchange="pilih('diterima')">
                    <label for="p-ok" class="ok"><x-icon name="check-circle" /> Diterima sesuai</label>
                    <input type="radio" name="pilihan" id="p-bad" value="bermasalah" @checked($pilih === 'bermasalah') onchange="pilih('bermasalah')">
                    <label for="p-bad" class="bad"><x-icon name="alert" /> Tidak sesuai</label>
                </div>

                <form method="POST" action="{{ route('konfirmasi.terima', $d->token) }}" id="f-ok" class="{{ $pilih === 'diterima' ? '' : 'hidden' }}">
                    @csrf
                    <div class="field">
                        <label>Nama penerima <span class="req">*</span></label>
                        <input class="input @error('nama_pengonfirmasi') is-invalid @enderror" name="nama_pengonfirmasi" value="{{ old('nama_pengonfirmasi') }}" placeholder="Nama pengurus yang menerima">
                        @error('nama_pengonfirmasi') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-green btn-block" style="padding:14px"><x-icon name="check" /> Konfirmasi Barang Diterima</button>
                </form>

                <form method="POST" action="{{ route('konfirmasi.laporkan', $d->token) }}" id="f-bad" class="{{ $pilih === 'bermasalah' ? '' : 'hidden' }}">
                    @csrf
                    <div class="field">
                        <label>Nama pelapor <span class="req">*</span></label>
                        <input class="input @error('nama_pengonfirmasi') is-invalid @enderror" name="nama_pengonfirmasi" value="{{ old('nama_pengonfirmasi') }}" placeholder="Nama pengurus">
                        @error('nama_pengonfirmasi') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label>Catatan ketidaksesuaian <span class="req">*</span></label>
                        <textarea class="input @error('catatan_penerima') is-invalid @enderror" name="catatan_penerima" rows="3" placeholder="contoh: jumlah mukena hanya 8 dari 10, 2 dalam kondisi sobek">{{ old('catatan_penerima') }}</textarea>
                        @error('catatan_penerima') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-block" style="padding:14px;background:var(--red);color:#fff"><x-icon name="send" /> Kirim Laporan</button>
                </form>
            </div>
        @elseif ($d->status === 'disiapkan')
            <div class="alert alert-warn"><x-icon name="info" /><div>Barang masih <b>disiapkan</b> oleh pengelola dan belum dikirim. Konfirmasi dapat dilakukan setelah barang dikirim.</div></div>
        @else
            <div class="alert {{ $d->status === 'diterima' ? 'alert-success' : 'alert-error' }}"><x-icon :name="$d->status === 'diterima' ? 'check-circle' : 'alert'" />
                <div>Distribusi ini <b>sudah dikonfirmasi</b> sebagai <b>{{ \App\Models\Distribusi::STATUS[$d->status] }}</b> oleh {{ $d->nama_pengonfirmasi }} pada {{ $d->dikonfirmasi_at->translatedFormat('d M Y, H:i') }} WIB.
                @if ($d->catatan_penerima)<div style="font-weight:400;margin-top:4px">“{{ $d->catatan_penerima }}”</div>@endif</div>
            </div>
        @endif

        <div class="card card-pad">
            <h3 style="font-size:16px;margin-bottom:14px">Riwayat Pelacakan</h3>
            @include('partials.timeline', ['riwayat' => $riwayat])
        </div>

        <p class="center small muted">Lumyna by Rekyndness · Souls, Illuminated</p>
    </div>
</div>
<script>
function pilih(v) {
    document.getElementById('f-ok').classList.toggle('hidden', v !== 'diterima');
    document.getElementById('f-bad').classList.toggle('hidden', v !== 'bermasalah');
}
</script>
</body>
</html>
