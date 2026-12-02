<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use App\Models\UjiQr;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

/**
 * Uji keterbacaan dua library QR Code (Rumusan Masalah 3).
 * Keterbacaan (%) = jumlah pemindaian terbaca / jumlah seluruh pemindaian x 100%.
 */
class UjiQrController extends Controller
{
    public const UKURAN = [2, 3, 5];

    public function index(Request $request, QrCodeService $qr)
    {
        $contoh = Distribusi::latest('id')->first();
        $data = $contoh ? $contoh->urlKonfirmasi() : url('/konfirmasi/00000000-0000-0000-0000-000000000000');

        $hasil = UjiQr::latest()->get();

        // Matriks keterbacaan: library x media x ukuran
        $matriks = [];
        foreach (array_keys(QrCodeService::LIBRARIES) as $lib) {
            foreach (['layar', 'kertas'] as $media) {
                foreach (self::UKURAN as $u) {
                    $sel = $hasil->where('library', $lib)->where('media', $media)->where('ukuran_cm', $u);
                    $matriks[$lib][$media][$u] = [
                        'total' => $sel->count(),
                        'terbaca' => $sel->where('terbaca', true)->count(),
                    ];
                }
            }
        }

        $ringkasan = collect(QrCodeService::LIBRARIES)->map(function ($nama, $lib) use ($hasil) {
            $sel = $hasil->where('library', $lib);
            $total = $sel->count();
            $terbaca = $sel->where('terbaca', true)->count();

            return [
                'nama' => $nama,
                'total' => $total,
                'terbaca' => $terbaca,
                'persen' => $total ? round($terbaca / $total * 100, 1) : null,
            ];
        });

        return view('uji-qr.index', [
            'data' => $data,
            'contoh' => $contoh,
            'qr' => [
                'simple' => $qr->svg($data, 300, 'simple'),
                'endroid' => $qr->svg($data, 300, 'endroid'),
            ],
            'hasil' => $hasil,
            'matriks' => $matriks,
            'ringkasan' => $ringkasan,
            'ukuranList' => self::UKURAN,
            'aktif' => QrCodeService::aktif(),
        ]);
    }

    public function cetak(QrCodeService $qr)
    {
        $contoh = Distribusi::latest('id')->first();
        $data = $contoh ? $contoh->urlKonfirmasi() : url('/konfirmasi/00000000-0000-0000-0000-000000000000');

        return view('uji-qr.cetak', [
            'qr' => [
                'simple' => $qr->svg($data, 300, 'simple'),
                'endroid' => $qr->svg($data, 300, 'endroid'),
            ],
            'ukuranList' => self::UKURAN,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'library' => ['required', 'in:simple,endroid'],
            'media' => ['required', 'in:layar,kertas'],
            'ukuran_cm' => ['required', 'integer', 'in:'.implode(',', self::UKURAN)],
            'perangkat' => ['required', 'string', 'max:100'],
            'terbaca' => ['required', 'boolean'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
        UjiQr::create($data);

        return back()->withInput($request->only('perangkat', 'media', 'ukuran_cm', 'library'))
            ->with('success', 'Hasil pemindaian dicatat.');
    }

    public function destroy(UjiQr $ujiQr)
    {
        $ujiQr->delete();

        return back()->with('success', 'Hasil pemindaian dihapus.');
    }
}
