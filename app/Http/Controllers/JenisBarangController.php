<?php

namespace App\Http\Controllers;

use App\Models\JenisBarang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisBarangController extends Controller
{
    public function index()
    {
        return view('jenis-barang.index', ['rekap' => JenisBarang::rekap()]);
    }

    public function store(Request $request)
    {
        JenisBarang::create($this->validated($request));

        return back()->with('success', 'Jenis barang ditambahkan.');
    }

    public function update(Request $request, JenisBarang $jenisBarang)
    {
        $jenisBarang->update($this->validated($request, $jenisBarang));

        return back()->with('success', 'Jenis barang diperbarui.');
    }

    public function destroy(JenisBarang $jenisBarang)
    {
        if ($jenisBarang->barangMasuks()->exists() || $jenisBarang->distribusiItems()->exists()) {
            return back()->with('error', 'Jenis barang sudah dipakai pada transaksi dan tidak dapat dihapus.');
        }
        $jenisBarang->delete();

        return back()->with('success', 'Jenis barang dihapus.');
    }

    private function validated(Request $request, ?JenisBarang $jb = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('jenis_barangs', 'nama')->ignore($jb?->id)],
            'satuan' => ['required', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
