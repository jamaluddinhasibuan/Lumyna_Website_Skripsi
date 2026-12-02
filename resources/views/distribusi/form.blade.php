@extends('layouts.app')
@section('title', $distribusi->exists ? 'Ubah Distribusi' : 'Buat Distribusi')

@php
    $oldItems = old('items', $distribusi->exists
        ? $distribusi->items->map(fn ($i) => ['jenis_barang_id' => $i->jenis_barang_id, 'jumlah' => $i->jumlah])->all()
        : [['jenis_barang_id' => '', 'jumlah' => '']]);
    // Stok yang tersedia untuk form ini (saat mengubah, jumlah milik distribusi ini dikembalikan dulu).
    $stokMap = $rekap->mapWithKeys(function ($r) use ($distribusi) {
        $milikIni = $distribusi->exists ? (int) $distribusi->items->where('jenis_barang_id', $r->id)->sum('jumlah') : 0;
        return [$r->id => ['nama' => $r->nama, 'satuan' => $r->satuan, 'stok' => $r->stok + $milikIni]];
    });
@endphp

@section('content')
<a href="{{ $distribusi->exists ? route('distribusi.show', $distribusi) : route('distribusi.index') }}" class="back"><x-icon name="arrow-left" size="sm" /> Kembali</a>
<div class="page-head">
    <div>
        <h1>{{ $distribusi->exists ? 'Ubah Distribusi '.$distribusi->kode : 'Buat Distribusi' }}</h1>
        <p>Kode, token unik, dan QR Code dibuat otomatis setelah disimpan</p>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-error"><x-icon name="alert" /><div>Periksa kembali isian: {{ $errors->first() }}</div></div>
@endif

<form method="POST" action="{{ $distribusi->exists ? route('distribusi.update', $distribusi) : route('distribusi.store') }}" novalidate>
    @csrf
    @if ($distribusi->exists) @method('PUT') @endif
    <div class="grid g-main">
        <div>
            <div class="card card-pad mb">
                <h3 style="font-size:15.5px;margin-bottom:16px">Tujuan Distribusi</h3>
                <div class="form-grid">
                    <div class="field">
                        <label for="mitra_id">Penerima (Masjid / Musala) <span class="req">*</span></label>
                        <select id="mitra_id" name="mitra_id" class="select @error('mitra_id') is-invalid @enderror">
                            <option value="">— Pilih penerima —</option>
                            @foreach ($penerimaList as $m)
                                <option value="{{ $m->id }}" @selected(old('mitra_id', $distribusi->mitra_id) == $m->id)>{{ $m->nama }}{{ $m->kota ? ' — '.$m->kota : '' }}</option>
                            @endforeach
                        </select>
                        @error('mitra_id') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="tanggal_distribusi">Tanggal Distribusi <span class="req">*</span></label>
                        <input type="date" id="tanggal_distribusi" name="tanggal_distribusi" class="input @error('tanggal_distribusi') is-invalid @enderror" value="{{ old('tanggal_distribusi', optional($distribusi->tanggal_distribusi)->toDateString()) }}">
                        @error('tanggal_distribusi') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="field" style="margin-bottom:0">
                    <label for="catatan">Catatan</label>
                    <input id="catatan" name="catatan" class="input" value="{{ old('catatan', $distribusi->catatan) }}" placeholder="contoh: penyaluran tahap 1">
                </div>
            </div>

            <div class="card card-pad">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <h3 style="font-size:15.5px">Barang yang Disalurkan</h3>
                    <button type="button" class="btn btn-soft btn-sm" onclick="tambahBaris()"><x-icon name="plus" size="sm" /> Tambah Barang</button>
                </div>
                @error('items') <div class="error" style="margin-bottom:10px"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                <div class="item-row small muted" style="margin-bottom:6px"><span>Jenis barang</span><span>Jumlah</span><span></span></div>
                <div id="items">
                    @foreach ($oldItems as $i => $it)
                        <div class="item-row">
                            <div>
                                <select name="items[{{ $i }}][jenis_barang_id]" class="select jenis @error("items.$i.jenis_barang_id") is-invalid @enderror" onchange="infoStok(this)">
                                    <option value="">— Pilih —</option>
                                    @foreach ($stokMap as $id => $s)
                                        <option value="{{ $id }}" @selected(($it['jenis_barang_id'] ?? '') == $id) @disabled($s['stok'] <= 0 && ($it['jenis_barang_id'] ?? '') != $id)>{{ $s['nama'] }} (stok {{ $s['stok'] }})</option>
                                    @endforeach
                                </select>
                                @error("items.$i.jenis_barang_id") <div class="error">{{ $message }}</div> @enderror
                                <div class="stok-hint"></div>
                            </div>
                            <div>
                                <input type="number" min="1" name="items[{{ $i }}][jumlah]" value="{{ $it['jumlah'] ?? '' }}" class="input @error("items.$i.jumlah") is-invalid @enderror" placeholder="0">
                                @error("items.$i.jumlah") <div class="error">{{ $message }}</div> @enderror
                            </div>
                            <button type="button" class="icon-btn red" onclick="hapusBaris(this)" title="Hapus baris" style="margin-top:4px"><x-icon name="trash" size="sm" /></button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div style="align-self:start">
            <div class="card card-pad mb">
                <h3 style="font-size:15px;margin-bottom:12px">Stok Tersedia</h3>
                <div class="items-list">
                    @foreach ($stokMap as $s)
                        <div><span>{{ $s['nama'] }}</span><span class="{{ $s['stok'] > 0 ? 't-green' : 'muted' }}">{{ $s['stok'] }} {{ $s['satuan'] }}</span></div>
                    @endforeach
                </div>
            </div>
            <div class="card card-pad">
                <h3 style="font-size:15px;margin-bottom:10px">Alur status</h3>
                <p class="muted small" style="margin:0 0 12px">Distribusi baru berstatus <b>Disiapkan</b>. Admin menandai <b>Dikirim</b>, lalu penerima memindai QR Code untuk konfirmasi <b>Diterima</b> atau <b>Bermasalah</b>.</p>
                <button class="btn btn-primary btn-block" type="submit"><x-icon name="check" /> {{ $distribusi->exists ? 'Simpan Perubahan' : 'Simpan & Buat QR Code' }}</button>
            </div>
        </div>
    </div>
</form>

<template id="row-tpl">
    <div class="item-row">
        <div>
            <select name="items[__i__][jenis_barang_id]" class="select jenis" onchange="infoStok(this)">
                <option value="">— Pilih —</option>
                @foreach ($stokMap as $id => $s)
                    <option value="{{ $id }}" @disabled($s['stok'] <= 0)>{{ $s['nama'] }} (stok {{ $s['stok'] }})</option>
                @endforeach
            </select>
            <div class="stok-hint"></div>
        </div>
        <div><input type="number" min="1" name="items[__i__][jumlah]" class="input" placeholder="0"></div>
        <button type="button" class="icon-btn red" onclick="hapusBaris(this)" title="Hapus baris" style="margin-top:4px"><x-icon name="trash" size="sm" /></button>
    </div>
</template>
@endsection

@push('scripts')
<script>
const STOK = @json($stokMap);
let idx = {{ count($oldItems) }};
function tambahBaris() {
    const html = document.getElementById('row-tpl').innerHTML.replaceAll('__i__', idx++);
    document.getElementById('items').insertAdjacentHTML('beforeend', html);
}
function hapusBaris(btn) {
    const rows = document.querySelectorAll('#items .item-row');
    if (rows.length > 1) btn.closest('.item-row').remove();
}
function infoStok(sel) {
    const s = STOK[sel.value];
    const hint = sel.parentElement.querySelector('.stok-hint');
    const qty = sel.closest('.item-row').querySelector('input[type=number]');
    if (s) { hint.textContent = 'Maksimal ' + s.stok + ' ' + s.satuan; qty.max = s.stok; } else { hint.textContent = ''; qty.removeAttribute('max'); }
}
document.querySelectorAll('#items select.jenis').forEach(infoStok);
</script>
@endpush
