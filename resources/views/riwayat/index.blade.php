@extends('layouts.app')
@section('title', 'Riwayat Pelacakan')

@section('content')
<div class="page-head">
    <div>
        <h1>Riwayat Pelacakan</h1>
        <p>Catatan perubahan status distribusi dan pencatatan barang masuk</p>
    </div>
</div>

<div class="card mb">
    <form class="toolbar" method="GET" style="border-bottom:0">
        <div class="search"><x-icon name="search" size="sm" /><input class="input" name="cari" value="{{ request('cari') }}" placeholder="Cari kode distribusi / aktivitas..."></div>
        <select class="select" name="log" onchange="this.form.submit()">
            <option value="">Semua aktivitas</option>
            <option value="distribusi" @selected(request('log') === 'distribusi')>Distribusi</option>
            <option value="barang_masuk" @selected(request('log') === 'barang_masuk')>Barang masuk</option>
        </select>
        <input type="date" class="input" name="dari" value="{{ request('dari') }}">
        <span class="muted">–</span>
        <input type="date" class="input" name="sampai" value="{{ request('sampai') }}">
        <button class="btn btn-soft">Terapkan</button>
        @if (request()->hasAny(['cari', 'log', 'dari', 'sampai']))<a class="btn btn-soft" href="{{ route('riwayat.index') }}">Reset</a>@endif
    </form>
</div>

@forelse ($grouped as $hari => $list)
    <div class="day-sep"><span>{{ $hari }}</span></div>
    <div class="timeline" style="padding-left:30px">
        @foreach ($list as $a)
            @php
                $isDist = $a->log_name === 'distribusi';
                $baru = $a->getProperty('status_baru');
                $lama = $a->getProperty('status_lama');
            @endphp
            <div class="tl-item" style="padding-bottom:12px">
                <span class="tl-dot {{ $isDist ? $baru : 'barang' }}" style="left:-30px;top:22px"></span>
                <div class="card log-card">
                    <div>
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:4px">
                            <span class="badge {{ $isDist ? 'b-primary' : 'b-purple' }}">{{ $isDist ? 'Distribusi' : 'Barang masuk' }}</span>
                            @if ($a->subject)
                                @if ($isDist)
                                    <a class="mono small" href="{{ route('distribusi.show', $a->subject) }}">{{ $a->subject->kode }}</a>
                                    <span class="small muted">→ {{ $a->subject->mitra->nama ?? '' }}</span>
                                @else
                                    <span class="mono small">{{ $a->subject->kode }}</span>
                                @endif
                            @endif
                        </div>
                        <div style="font-weight:700">{{ $a->description }}</div>
                        <div class="tl-meta">{{ $a->created_at->format('H:i') }} WIB · oleh {{ $a->causer->name ?? $a->getProperty('oleh') ?? 'Penerima' }}</div>
                        @if ($a->getProperty('catatan'))<div class="tl-note">“{{ $a->getProperty('catatan') }}”</div>@endif
                        @if (! $isDist && $a->attribute_changes && $a->attribute_changes->get('attributes'))
                            @php $attr = $a->attribute_changes->get('attributes'); @endphp
                            <div class="small muted" style="margin-top:4px">Jumlah: {{ $attr['jumlah'] ?? '-' }}</div>
                        @endif
                    </div>
                    @if ($isDist && $baru)
                        <div style="display:flex;align-items:center;gap:8px" class="small muted">
                            @if ($lama) Sebelum: <x-status :status="$lama" /> <x-icon name="arrow-right" size="sm" /> @endif
                            Sesudah: <x-status :status="$baru" />
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@empty
    <div class="card"><div class="empty"><div class="ic"><x-icon name="history" /></div>Belum ada riwayat.</div></div>
@endforelse

@if ($logs->hasPages())
    <div class="card mt">@include('partials.pager', ['p' => $logs])</div>
@endif
@endsection
