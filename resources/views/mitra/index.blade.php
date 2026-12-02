@extends('layouts.app')
@section('title', 'Data Mitra')

@section('content')
<div class="page-head">
    <div>
        <h1>Data Mitra</h1>
        <p>Pemberi barang dan lembaga penerima (masjid / musala)</p>
    </div>
    <div class="actions">
        <button class="btn btn-primary" onclick="bukaMitra()"><x-icon name="plus" /> Tambah Mitra</button>
    </div>
</div>

<div class="alert alert-info"><x-icon name="info" /><div>Registrasi dan verifikasi mitra berada di luar cakupan modul ini. Data mitra di sini dipakai sebagai sumber barang masuk dan tujuan distribusi.</div></div>
@if ($errors->any())
    <div class="alert alert-error"><x-icon name="alert" /><div>{{ $errors->first() }}</div></div>
@endif

<div class="card">
    <form class="toolbar" method="GET">
        <div class="seg">
            <a href="{{ route('mitra.index') }}" class="{{ ! $jenis ? 'on' : '' }}">Semua</a>
            <a href="{{ route('mitra.index', ['jenis' => 'pemberi']) }}" class="{{ $jenis === 'pemberi' ? 'on' : '' }}">Pemberi</a>
            <a href="{{ route('mitra.index', ['jenis' => 'penerima']) }}" class="{{ $jenis === 'penerima' ? 'on' : '' }}">Penerima</a>
        </div>
        @if ($jenis) <input type="hidden" name="jenis" value="{{ $jenis }}"> @endif
        <div class="search"><x-icon name="search" size="sm" /><input class="input" name="cari" value="{{ request('cari') }}" placeholder="Cari nama mitra..."></div>
    </form>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Peran</th><th>Penanggung Jawab</th><th>Alamat</th><th class="right">Transaksi</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($mitras as $m)
                <tr>
                    <td><div class="cell-main"><span class="cell-ic {{ $m->jenis === 'penerima' ? 'bg-green' : '' }}"><x-icon :name="$m->jenis === 'penerima' ? 'mosque' : 'users'" size="sm" /></span><div><div class="cell-title">{{ $m->nama }}</div><div class="cell-sub">{{ $m->kategori }}</div></div></div></td>
                    <td><span class="badge {{ $m->jenis === 'penerima' ? 'b-diterima' : 'b-primary' }}">{{ ucfirst($m->jenis) }}</span></td>
                    <td>{{ $m->penanggung_jawab ?: '—' }}<div class="cell-sub">{{ $m->telepon }}</div></td>
                    <td class="muted">{{ $m->alamat ?: '—' }}@if($m->kota)<div class="cell-sub">{{ $m->kota }}</div>@endif</td>
                    <td class="right">{{ $m->jenis === 'penerima' ? $m->distribusis_count.' distribusi' : $m->barang_masuks_count.' barang masuk' }}</td>
                    <td><div class="row-actions"><button class="icon-btn" onclick="bukaMitra({{ json_encode($m->only('id', 'nama', 'jenis', 'kategori', 'penanggung_jawab', 'telepon', 'alamat', 'kota')) }})"><x-icon name="edit" size="sm" /></button></div></td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty">Tidak ada mitra.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal-bg" id="modal-mitra">
    <div class="modal">
        <div class="modal-head"><h3 id="mm-title">Tambah Mitra</h3><button class="icon-btn gray" onclick="closeModal('modal-mitra')"><x-icon name="x" size="sm" /></button></div>
        <form class="modal-body" method="POST" id="mm-form" action="{{ route('mitra.store') }}">
            @csrf
            <input type="hidden" name="_method" id="mm-method" value="POST">
            <div class="field"><label>Nama <span class="req">*</span></label><input class="input" name="nama" id="mm-nama" required></div>
            <div class="form-grid">
                <div class="field"><label>Peran <span class="req">*</span></label>
                    <select class="select" name="jenis" id="mm-jenis"><option value="pemberi">Pemberi barang</option><option value="penerima">Penerima (masjid/musala)</option></select></div>
                <div class="field"><label>Kategori</label><input class="input" name="kategori" id="mm-kategori" placeholder="Masjid / Musala / Donatur"></div>
                <div class="field"><label>Penanggung Jawab</label><input class="input" name="penanggung_jawab" id="mm-pj"></div>
                <div class="field"><label>Telepon</label><input class="input" name="telepon" id="mm-telepon"></div>
            </div>
            <div class="field"><label>Alamat</label><input class="input" name="alamat" id="mm-alamat"></div>
            <div class="field"><label>Kota</label><input class="input" name="kota" id="mm-kota"></div>
            <div class="form-actions"><button type="button" class="btn btn-light" onclick="closeModal('modal-mitra')">Batal</button><button class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function bukaMitra(m) {
    const base = @json(url('mitra'));
    document.getElementById('mm-title').textContent = m ? 'Ubah Mitra' : 'Tambah Mitra';
    document.getElementById('mm-form').action = m ? base + '/' + m.id : base;
    document.getElementById('mm-method').value = m ? 'PUT' : 'POST';
    const f = { nama: 'nama', jenis: 'jenis', kategori: 'kategori', pj: 'penanggung_jawab', telepon: 'telepon', alamat: 'alamat', kota: 'kota' };
    for (const [id, key] of Object.entries(f)) document.getElementById('mm-' + id).value = m ? (m[key] || '') : (key === 'jenis' ? 'pemberi' : '');
    openModal('modal-mitra');
}
</script>
@endpush
