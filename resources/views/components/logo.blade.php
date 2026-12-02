@props(['height' => 40])
{{-- Logo sementara bergaya Lumyna. Ganti dengan file logo resmi bila tersedia:
     simpan di public/img/logo.png, maka otomatis dipakai. --}}
@if (file_exists(public_path('img/logo.png')))
    <img src="{{ asset('img/logo.png') }}" alt="Lumyna by Rekyndness" style="height: {{ $height }}px; width: auto;">
@else
<svg viewBox="0 0 132 64" style="height: {{ $height }}px; width: auto;" role="img" aria-label="Lumyna by Rekyndness">
    <rect x="2" y="12" width="40" height="40" rx="11" fill="#7c3aed"/>
    <path d="M28 22a12 12 0 1 0 6 19 10 10 0 1 1-6-19Z" fill="#fff"/>
    <path d="m31.5 26 1.3 2.7 3 .4-2.2 2 .6 3-2.7-1.5-2.6 1.5.5-3-2.2-2 3-.4Z" fill="#fff"/>
    <rect x="38" y="6" width="92" height="46" rx="17" fill="#ee6a4c"/>
    <path d="M50 48 44 58l14-8Z" fill="#ee6a4c"/>
    <text x="84" y="31" text-anchor="middle" font-family="Nunito, Segoe UI, sans-serif" font-weight="900" font-size="15" fill="#fff">LÜ</text>
    <text x="84" y="48" text-anchor="middle" font-family="Nunito, Segoe UI, sans-serif" font-weight="900" font-size="17" fill="#fff">myna</text>
    <text x="96" y="62" text-anchor="middle" font-family="Nunito, Segoe UI, sans-serif" font-weight="700" font-size="6.5" fill="#c9411f">by Rekyndness</text>
</svg>
@endif
