@extends('layouts.app')
@section('title', 'Pindai QR Code')

@section('content')
<div class="page-head">
    <div>
        <h1>Pindai QR Code</h1>
        <p>Arahkan kamera ke QR Code pada label distribusi</p>
    </div>
</div>

<div class="grid g-main">
    <div class="card card-pad">
        <div id="reader"></div>
        <div id="hasil" class="alert alert-info hidden mt"></div>
    </div>
    <div class="card card-pad" style="align-self:start">
        <h3 style="font-size:15px;margin-bottom:10px">Petunjuk</h3>
        <ol class="muted" style="padding-left:18px;margin:0;display:grid;gap:8px">
            <li>Izinkan akses kamera pada peramban.</li>
            <li>Arahkan kamera ke QR Code hingga terbaca.</li>
            <li>Halaman konfirmasi distribusi akan terbuka otomatis.</li>
        </ol>
        <p class="small muted" style="margin-top:14px">Kamera hanya dapat diakses lewat <b>HTTPS</b> atau <b>localhost</b>. Alternatifnya, pindai dengan aplikasi kamera bawaan HP.</p>
        <div class="field mt">
            <label>Atau unggah foto QR Code</label>
            <input type="file" accept="image/*" class="input" id="file-qr">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
<script>
const BASE = @json(url('/konfirmasi/'));
const box = document.getElementById('hasil');
function tangani(text) {
    box.classList.remove('hidden');
    if (text.startsWith(BASE)) {
        box.className = 'alert alert-success mt';
        box.textContent = 'QR Code terbaca. Membuka halaman konfirmasi...';
        window.location.href = text;
    } else {
        box.className = 'alert alert-error mt';
        box.textContent = 'QR Code tidak dikenali sebagai distribusi Lumyna: ' + text;
    }
}
const scanner = new Html5QrcodeScanner('reader', { fps: 10, qrbox: { width: 250, height: 250 }, rememberLastUsedCamera: true }, false);
scanner.render((text) => { scanner.clear(); tangani(text); }, () => {});

document.getElementById('file-qr').addEventListener('change', (e) => {
    if (!e.target.files.length) return;
    const h = new Html5Qrcode('reader-file-tmp');
    h.scanFile(e.target.files[0], false).then(tangani).catch(() => {
        box.className = 'alert alert-error mt'; box.textContent = 'QR Code tidak terbaca dari gambar.';
    });
});
</script>
<div id="reader-file-tmp" style="display:none"></div>
@endpush
