<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Lembar Uji Keterbacaan QR Code</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <style>
        body { background: #fff; padding: 16mm; }
        .lib { border: 1px solid #e5e7eb; border-radius: 12px; padding: 10mm; margin-bottom: 10mm; page-break-inside: avoid; }
        .lib h2 { font-size: 16px; margin-bottom: 6mm; }
        .row { display: flex; gap: 14mm; align-items: flex-end; }
        .row figure { margin: 0; text-align: center; }
        .row figure div svg { width: 100%; height: 100%; display: block; }
        .row figcaption { font-size: 11px; margin-top: 2mm; color: #475569; }
    </style>
</head>
<body>
<div class="no-print" style="margin-bottom:16px;display:flex;gap:8px">
    <button class="btn btn-primary" onclick="window.print()">Cetak</button>
    <span class="muted small" style="align-self:center">Cetak dengan skala 100% (jangan "fit to page") agar ukuran cm tepat.</span>
</div>
<h1 style="font-size:20px;margin-bottom:8mm">Lembar Uji Keterbacaan QR Code — Lumyna</h1>
@foreach ($qr as $lib => $svg)
    <div class="lib">
        <h2>{{ \App\Services\QrCodeService::LIBRARIES[$lib] }}</h2>
        <div class="row">
            @foreach ($ukuranList as $u)
                <figure>
                    <div style="width: {{ $u }}cm; height: {{ $u }}cm;">{!! $svg !!}</div>
                    <figcaption>{{ $u }} × {{ $u }} cm</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
@endforeach
</body>
</html>
