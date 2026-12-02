@extends('layouts.app')
@section('title', 'Jenis Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Jenis Barang</h1>
        <p>Daftar jenis perlengkapan ibadah beserta rekap stoknya</p>
    </div>
    <div class="actions">
        <button class="btn btn-primary" onclick="bukaForm()"><x-icon name="plus" /> Tambah Jenis</button>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-error"><x-icon name="alert" /><div>{{ $errors->first() }}</div></div>
@endif

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Satuan</th><th class="right">Total Masuk</th><th class="right">Disalurkan</th><th class="right">Stok</th><th>Keterangan</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($rekap as $j)
                <tr>
                    <td><div class="cell-main"><span class="cell-ic"><x-icon name="tag" size="sm" /></span><span class="cell-title">{{ $j->nama }}</span></div></td>
                    <td><span class="chip">{{ $j->satuan }}</span></td>
                    <td class="right">{{ number_format($j->total_masuk) }}</td>
                    <td class="right">{{ number_format($j->total_keluar) }}</td>
                    <td class="right"><span class="qty t-green">{{ number_format($j->stok) }}</span></td>
                    <td class="muted">{{ $j->keterangan ?: '—' }}</td>
                    <td>
                        <div class="row-actions">
                            <button class="icon-btn" title="Ubah" onclick="bukaForm({{ json_encode($j->only('id', 'nama', 'satuan', 'keterangan')) }})"><x-icon name="edit" size="sm" /></button>
                            <form method="POST" action="{{ route('jenis-barang.destroy', $j) }}" data-confirm="Hapus jenis barang {{ $j->nama }}?">
                                @csrf @method('DELETE')
                                <button class="icon-btn red" title="Hapus"><x-icon name="trash" size="sm" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty">Belum ada jenis barang.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal-bg" id="modal-jenis">
    <div class="modal">
        <div class="modal-head"><h3 id="mj-title">Tambah Jenis Barang</h3><button class="icon-btn gray" onclick="closeModal('modal-jenis')"><x-icon name="x" size="sm" /></button></div>
        <form class="modal-body" method="POST" id="mj-form" action="{{ route('jenis-barang.store') }}">
            @csrf
            <input type="hidden" name="_method" id="mj-method" value="POST">
            <div class="field"><label>Nama <span class="req">*</span></label><input class="input" name="nama" id="mj-nama" required placeholder="contoh: Mukena"></div>
            <div class="field"><label>Satuan <span class="req">*</span></label><input class="input" name="satuan" id="mj-satuan" required placeholder="pcs / set / gulung / eks" value="pcs"></div>
            <div class="field"><label>Keterangan</label><input class="input" name="keterangan" id="mj-ket"></div>
            <div class="form-actions"><button type="button" class="btn btn-light" onclick="closeModal('modal-jenis')">Batal</button><button class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function bukaForm(j) {
    const base = @json(url('jenis-barang'));
    document.getElementById('mj-title').textContent = j ? 'Ubah Jenis Barang' : 'Tambah Jenis Barang';
    document.getElementById('mj-form').action = j ? base + '/' + j.id : base;
    document.getElementById('mj-method').value = j ? 'PUT' : 'POST';
    document.getElementById('mj-nama').value = j ? j.nama : '';
    document.getElementById('mj-satuan').value = j ? j.satuan : 'pcs';
    document.getElementById('mj-ket').value = j ? (j.keterangan || '') : '';
    openModal('modal-jenis');
}
</script>
@endpush
