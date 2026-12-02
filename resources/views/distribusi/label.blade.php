<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Label QR {{ $d->kode }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <style>
        body { background: #f1f5f9; }
        .sheet { max-width: 420px; margin: 30px auto; }
        .label-card { background: #fff; border: 2px dashed #cbd5e1; border-radius: 16px; padding: 22px; text-align: center; }
        .label-card .qr svg { width: 60mm; height: 60mm; }
        .label-card h2 { font-size: 20px; margin: 6px 0 2px; font-family: ui-monospace, Consolas, monospace; }
        .label-card .to { font-weight: 800; font-size: 16px; margin-top: 10px; }
        .label-card ul { list-style: none; padding: 0; margin: 10px 0 0; font-size: 13px; }
        .label-card .how { font-size: 11.5px; color: #64748b; margin-top: 12px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        @media print { body { background: #fff; } .sheet { margin: 0 auto; } }
    </style>
</head>
<body>
<div class="sheet">
    <div class="no-print" style="display:flex;gap:8px;justify-content:center;margin-bottom:16px">
        <button class="btn btn-primary" onclick="window.print()">Cetak</button>
        <button class="btn btn-light" onclick="window.close()">Tutup</button>
    </div>
    <div class="label-card">
        <x-logo :height="40" />
        <div class="qr">{!! $qrSvg !!}</div>
        <h2>{{ $d->kode }}</h2>
        <div class="small muted">{{ $d->tanggal_distribusi->translatedFormat('d F Y') }}</div>
        <div class="to">Untuk: {{ $d->mitra->nama }}</div>
        <ul>
            @foreach ($d->items as $it)
                <li>{{ $it->jenisBarang->nama }} — {{ $it->jumlah }} {{ $it->jenisBarang->satuan }}</li>
            @endforeach
        </ul>
        <div class="how">Pindai QR Code ini dengan kamera HP untuk mengonfirmasi penerimaan barang atau melaporkan barang yang tidak sesuai.</div>
    </div>
</div>
</body>
</html>
