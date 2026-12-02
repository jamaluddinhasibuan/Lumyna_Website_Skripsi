<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $logs = Activity::with(['subject', 'causer'])
            ->whereIn('log_name', ['distribusi', 'barang_masuk'])
            ->when(in_array($request->log, ['distribusi', 'barang_masuk']), fn ($q) => $q->where('log_name', $request->log))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->sampai))
            ->when($request->filled('cari'), function ($q) use ($request) {
                $ids = Distribusi::where('kode', 'like', '%'.$request->cari.'%')->pluck('id');
                $q->where(fn ($w) => $w->where('description', 'like', '%'.$request->cari.'%')
                    ->orWhere(fn ($s) => $s->where('subject_type', (new Distribusi)->getMorphClass())->whereIn('subject_id', $ids)));
            })
            ->latest('id')
            ->paginate(20)->withQueryString();

        return view('riwayat.index', [
            'logs' => $logs,
            'grouped' => $logs->getCollection()->groupBy(fn ($l) => $l->created_at->translatedFormat('l, d F Y')),
        ]);
    }
}
