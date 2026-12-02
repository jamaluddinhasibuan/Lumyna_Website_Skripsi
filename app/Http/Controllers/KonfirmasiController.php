<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use Illuminate\Http\Request;

/**
 * Halaman publik yang dibuka penerima setelah memindai QR Code.
 * Akses dibatasi oleh token UUID unik pada tautan, tanpa perlu login.
 */
class KonfirmasiController extends Controller
{
    public function show(string $token)
    {
        $d = $this->cari($token);

        return view('konfirmasi.show', [
            'd' => $d->load(['mitra', 'items.jenisBarang']),
            'riwayat' => $d->riwayat(),
        ]);
    }

    public function terima(Request $request, string $token)
    {
        $d = $this->cari($token);
        if ($pesan = $this->tolak($d)) {
            return back()->with('error', $pesan);
        }

        $data = $request->validate([
            'nama_pengonfirmasi' => ['required', 'string', 'max:100'],
        ], ['nama_pengonfirmasi.required' => 'Nama penerima wajib diisi.']);

        $d->konfirmasiDiterima($data['nama_pengonfirmasi']);

        return redirect()->route('konfirmasi.show', $token)
            ->with('success', 'Terima kasih, penerimaan barang berhasil dikonfirmasi.');
    }

    public function laporkan(Request $request, string $token)
    {
        $d = $this->cari($token);
        if ($pesan = $this->tolak($d)) {
            return back()->with('error', $pesan);
        }

        $data = $request->validate([
            'nama_pengonfirmasi' => ['required', 'string', 'max:100'],
            'catatan_penerima' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'nama_pengonfirmasi.required' => 'Nama pelapor wajib diisi.',
            'catatan_penerima.required' => 'Catatan wajib diisi: jelaskan barang yang tidak sesuai.',
            'catatan_penerima.min' => 'Catatan terlalu singkat, minimal 5 karakter.',
        ]);

        $d->laporkanBermasalah($data['nama_pengonfirmasi'], $data['catatan_penerima']);

        return redirect()->route('konfirmasi.show', $token)
            ->with('success', 'Laporan telah dikirim ke pengelola Lumyna.');
    }

    private function cari(string $token): Distribusi
    {
        return Distribusi::where('token', $token)->firstOrFail();
    }

    /** Mengembalikan pesan penolakan bila distribusi belum/tidak bisa dikonfirmasi. */
    private function tolak(Distribusi $d): ?string
    {
        return match ($d->status) {
            'disiapkan' => 'Barang masih disiapkan dan belum dikirim, sehingga belum dapat dikonfirmasi.',
            'diterima', 'bermasalah' => 'Distribusi ini sudah dikonfirmasi sebelumnya.',
            default => null,
        };
    }
}
