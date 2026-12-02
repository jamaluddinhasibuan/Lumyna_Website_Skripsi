@extends('layouts.app')
@section('title', 'Modul '.$nomor)

@section('content')
<div class="page-head">
    <div>
        <h1>Modul {{ $nomor }}</h1>
        <p>{{ $modul['nama'] }}</p>
    </div>
</div>

<div class="card placeholder">
    <div class="ic"><x-icon :name="$modul['icon']" size="lg" /></div>
    <h2>Modul belum tersedia</h2>
    <p>Modul ini sedang dikembangkan oleh anggota tim lain dan akan diintegrasikan ke sistem bersama.</p>
</div>
@endsection
