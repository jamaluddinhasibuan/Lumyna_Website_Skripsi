<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Distribusi;
use App\Models\JenisBarang;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $rekap = JenisBarang::rekap();

        $statusCount = Distribusi::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('dashboard', [
            'rekap' => $rekap,
            'totalMasuk' => $rekap->sum('total_masuk'),
            'totalStok' => $rekap->sum('stok'),
            'totalTransaksiMasuk' => BarangMasuk::count(),
            'statusCount' => $statusCount,
            'totalDistribusi' => $statusCount->sum(),
            'distribusiTerbaru' => Distribusi::with(['mitra', 'items'])->latest()->take(5)->get(),
            'aktivitas' => Activity::with('subject')->where('log_name', 'distribusi')->latest('id')->take(6)->get(),
        ]);
    }
}
