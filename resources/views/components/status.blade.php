@props(['status'])
@php
$map = [
    'disiapkan' => ['clock', 'Disiapkan'],
    'dikirim' => ['truck', 'Dikirim'],
    'diterima' => ['check', 'Diterima'],
    'bermasalah' => ['alert', 'Bermasalah'],
];
[$icon, $label] = $map[$status] ?? ['info', ucfirst((string) $status)];
@endphp
<span {{ $attributes->merge(['class' => 'badge b-'.$status]) }}><x-icon :name="$icon" />{{ $label }}</span>
