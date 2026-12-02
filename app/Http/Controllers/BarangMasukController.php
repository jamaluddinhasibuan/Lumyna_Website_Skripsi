<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\JenisBarang;
use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $q = BarangMasuk::with(['jenisBarang', 'mitra'])
            ->when($request->filled('cari'), function ($query) use ($request) {
                $cari = $request->cari;
                $query->where(fn ($w) => $w->where('kode', 'like', "%$cari%")
                    ->orWhere('keterangan', 'like', "%$cari%")
                    ->orWhereHas('mitra', fn ($m) => $m->where('nama', 'like', "%$cari%")));
            })
            ->when($request->filled('jenis'), fn ($query) => $query->where('jenis_barang_id', $request->jenis))
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('tanggal_masuk', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('tanggal_masuk', '<=', $request->sampai))
            ->orderByDesc('tanggal_masuk')->orderByDesc('id');

        return view('barang-masuk.index', [
            'items' => $q->paginate(10)->withQueryString(),
            'rekap' => JenisBarang::rekap(),
            'jenisList' => JenisBarang::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('barang-masuk.form', [
            'item' => new BarangMasuk(['tanggal_masuk' => now()]),
            'jenisList' => JenisBarang::orderBy('nama')->get(),
            'pemberiList' => Mitra::pemberi()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['kode'] = BarangMasuk::kodeBaru();
        $data['user_id'] = $request->user()->id;
        $bm = BarangMasuk::create($data);

        return redirect()->route('barang-masuk.index')
            ->with('success', "Barang masuk {$bm->kode} berhasil dicatat.");
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        return view('barang-masuk.form', [
            'item' => $barangMasuk,
            'jenisList' => JenisBarang::orderBy('nama')->get(),
            'pemberiList' => Mitra::pemberi()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $data = $this->validated($request);

        // Jumlah tidak boleh membuat stok per jenis menjadi minus.
        $jenis = JenisBarang::find($data['jenis_barang_id']);
        $stokTanpaIni = $jenis->stokTersedia() - ($barangMasuk->jenis_barang_id == $jenis->id ? $barangMasuk->jumlah : 0);
        if ($stokTanpaIni + $data['jumlah'] < 0) {
            return back()->withInput()->withErrors([
                'jumlah' => 'Jumlah terlalu kecil: sebagian barang ini sudah didistribusikan.',
            ]);
        }

        $barangMasuk->update($data);

        return redirect()->route('barang-masuk.index')
            ->with('success', "Barang masuk {$barangMasuk->kode} berhasil diperbarui.");
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        if ($barangMasuk->jenisBarang->stokTersedia() - $barangMasuk->jumlah < 0) {
            return back()->with('error', 'Data tidak dapat dihapus karena barang sudah didistribusikan.');
        }

        $barangMasuk->delete();

        return back()->with('success', "Barang masuk {$barangMasuk->kode} dihapus.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'jenis_barang_id' => ['required', 'exists:jenis_barangs,id'],
            'mitra_id' => ['required', Rule::exists('mitras', 'id')->where('jenis', 'pemberi')],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'tanggal_masuk' => ['required', 'date', 'before_or_equal:today'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.integer' => 'Jumlah barang harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah barang minimal 1.',
            'tanggal_masuk.before_or_equal' => 'Tanggal masuk tidak boleh melebihi hari ini.',
        ], [
            'jenis_barang_id' => 'jenis barang',
            'mitra_id' => 'sumber barang',
            'tanggal_masuk' => 'tanggal masuk',
        ]);
    }
}
