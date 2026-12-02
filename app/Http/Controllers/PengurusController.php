<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use Illuminate\Http\Request;

/**
 * Tampilan untuk pengurus masjid/musala penerima: daftar distribusi ke lembaganya
 * dan pemindai QR Code lewat kamera (html5-qrcode).
 */
class PengurusController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra;

        return view('pengurus.index', [
            'mitra' => $mitra,
            'items' => $mitra
                ? Distribusi::with('items.jenisBarang')->where('mitra_id', $mitra->id)->latest('id')->get()
                : collect(),
        ]);
    }

    public function scan()
    {
        return view('scan');
    }
}
