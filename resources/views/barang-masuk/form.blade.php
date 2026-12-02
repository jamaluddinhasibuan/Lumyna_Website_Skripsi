@extends('layouts.app')
@section('title', $item->exists ? 'Ubah Barang Masuk' : 'Catat Barang Masuk')

@section('content')
<a href="{{ route('barang-masuk.index') }}" class="back"><x-icon name="arrow-left" size="sm" /> Kembali ke Barang Masuk</a>
<div class="page-head">
    <div>
        <h1>{{ $item->exists ? 'Ubah Barang Masuk' : 'Catat Barang Masuk' }}</h1>
        <p>{{ $item->exists ? 'Kode '.$item->kode : 'Barang yang diterima dari pemberi barang akan menambah rekap per jenis' }}</p>
    </div>
</div>

<div class="grid g-main">
    <div class="card card-pad">
        <form method="POST" action="{{ $item->exists ? route('barang-masuk.update', $item) : route('barang-masuk.store') }}" novalidate>
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="form-grid">
                <div class="field">
                    <label for="jenis_barang_id">Jenis Barang <span class="req">*</span></label>
                    <select id="jenis_barang_id" name="jenis_barang_id" class="select @error('jenis_barang_id') is-invalid @enderror">
                        <option value="">— Pilih jenis barang —</option>
                        @foreach ($jenisList as $j)
                            <option value="{{ $j->id }}" data-satuan="{{ $j->satuan }}" @selected(old('jenis_barang_id', $item->jenis_barang_id) == $j->id)>{{ $j->nama }}</option>
                        @endforeach
                    </select>
                    @error('jenis_barang_id') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                    <div class="help">Jenis belum ada? <a href="{{ route('jenis-barang.index') }}">Tambah jenis barang</a></div>
                </div>

                <div class="field">
                    <label for="jumlah">Jumlah <span class="req">*</span></label>
                    <input id="jumlah" type="number" min="1" name="jumlah" class="input @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $item->jumlah) }}" placeholder="contoh: 20">
                    @error('jumlah') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="mitra_id">Sumber Barang (Pemberi) <span class="req">*</span></label>
                    <select id="mitra_id" name="mitra_id" class="select @error('mitra_id') is-invalid @enderror">
                        <option value="">— Pilih pemberi barang —</option>
                        @foreach ($pemberiList as $m)
                            <option value="{{ $m->id }}" @selected(old('mitra_id', $item->mitra_id) == $m->id)>{{ $m->nama }} @if($m->kategori) ({{ $m->kategori }}) @endif</option>
                        @endforeach
                    </select>
                    @error('mitra_id') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="tanggal_masuk">Tanggal Masuk <span class="req">*</span></label>
                    <input id="tanggal_masuk" type="date" name="tanggal_masuk" max="{{ now()->toDateString() }}" class="input @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk', optional($item->tanggal_masuk)->toDateString()) }}">
                    @error('tanggal_masuk') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="field">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3" class="input @error('keterangan') is-invalid @enderror" placeholder="contoh: kondisi layak pakai, sudah dicuci">{{ old('keterangan', $item->keterangan) }}</textarea>
                @error('keterangan') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-primary" type="submit"><x-icon name="check" /> Simpan</button>
            </div>
        </form>
    </div>

    <div class="card card-pad" style="align-self:start">
        <h3 style="font-size:15px;margin-bottom:12px">Ketentuan pencatatan</h3>
        <ul class="muted" style="padding-left:18px;margin:0;display:grid;gap:8px">
            <li>Barang dicatat per <b>jenis</b> beserta <b>tanggal</b> dan <b>sumbernya</b>.</li>
            <li>Setiap pencatatan otomatis menambah rekap dan stok jenis barang tersebut.</li>
            <li>Jumlah harus angka bulat minimal 1.</li>
            <li>Data yang barangnya sudah disalurkan tidak dapat dihapus.</li>
        </ul>
    </div>
</div>
@endsection
