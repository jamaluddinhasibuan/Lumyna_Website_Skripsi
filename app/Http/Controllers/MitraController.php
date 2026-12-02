<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;

/**
 * Data mitra diasumsikan sudah tersedia (registrasi & verifikasi mitra di luar
 * cakupan penelitian). Halaman ini hanya untuk melihat dan merapikan data mitra
 * yang dipakai sebagai sumber barang masuk dan tujuan distribusi.
 */
class MitraController extends Controller
{
    public function index(Request $request)
    {
        $jenis = in_array($request->jenis, ['pemberi', 'penerima']) ? $request->jenis : null;

        return view('mitra.index', [
            'mitras' => Mitra::withCount(['barangMasuks', 'distribusis'])
                ->when($jenis, fn ($q) => $q->where('jenis', $jenis))
                ->when($request->filled('cari'), fn ($q) => $q->where('nama', 'like', '%'.$request->cari.'%'))
                ->orderBy('jenis')->orderBy('nama')->get(),
            'jenis' => $jenis,
        ]);
    }

    public function store(Request $request)
    {
        Mitra::create($this->validated($request));

        return back()->with('success', 'Data mitra ditambahkan.');
    }

    public function update(Request $request, Mitra $mitra)
    {
        $mitra->update($this->validated($request));

        return back()->with('success', 'Data mitra diperbarui.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'in:pemberi,penerima'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'penanggung_jawab' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
