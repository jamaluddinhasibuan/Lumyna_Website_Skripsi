<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use App\Models\JenisBarang;
use App\Models\Mitra;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DistribusiController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists((string) $request->status, Distribusi::STATUS) ? $request->status : null;

        $q = Distribusi::with(['mitra', 'items.jenisBarang'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($request->filled('cari'), function ($query) use ($request) {
                $cari = $request->cari;
                $query->where(fn ($w) => $w->where('kode', 'like', "%$cari%")
                    ->orWhereHas('mitra', fn ($m) => $m->where('nama', 'like', "%$cari%")));
            })
            ->latest('tanggal_distribusi')->latest('id');

        return view('distribusi.index', [
            'items' => $q->paginate(10)->withQueryString(),
            'status' => $status,
            'statusCount' => Distribusi::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function create()
    {
        return view('distribusi.form', [
            'distribusi' => new Distribusi(['tanggal_distribusi' => now()]),
            'penerimaList' => Mitra::penerima()->orderBy('nama')->get(),
            'rekap' => JenisBarang::rekap(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $distribusi = DB::transaction(function () use ($data, $request) {
            $d = Distribusi::create([
                'mitra_id' => $data['mitra_id'],
                'tanggal_distribusi' => $data['tanggal_distribusi'],
                'catatan' => $data['catatan'] ?? null,
                'user_id' => $request->user()->id,
            ]);
            foreach ($data['items'] as $item) {
                $d->items()->create($item);
            }
            $d->catatRiwayat('Distribusi dibuat dan barang disiapkan', null, $request->user());

            return $d;
        });

        return redirect()->route('distribusi.show', $distribusi)
            ->with('success', "Distribusi {$distribusi->kode} dibuat. QR Code siap dibagikan ke penerima.");
    }

    public function show(Distribusi $distribusi, QrCodeService $qr)
    {
        $distribusi->load(['mitra', 'items.jenisBarang', 'user']);

        return view('distribusi.show', [
            'd' => $distribusi,
            'qrSvg' => $qr->svg($distribusi->urlKonfirmasi(), 220),
            'riwayat' => $distribusi->riwayat()->load('causer'),
        ]);
    }

    public function edit(Distribusi $distribusi)
    {
        abort_unless($distribusi->status === 'disiapkan', 403, 'Distribusi yang sudah dikirim tidak dapat diubah.');

        return view('distribusi.form', [
            'distribusi' => $distribusi->load('items'),
            'penerimaList' => Mitra::penerima()->orderBy('nama')->get(),
            'rekap' => JenisBarang::rekap(),
        ]);
    }

    public function update(Request $request, Distribusi $distribusi)
    {
        abort_unless($distribusi->status === 'disiapkan', 403, 'Distribusi yang sudah dikirim tidak dapat diubah.');
        $data = $this->validated($request, $distribusi);

        DB::transaction(function () use ($data, $distribusi, $request) {
            $distribusi->update([
                'mitra_id' => $data['mitra_id'],
                'tanggal_distribusi' => $data['tanggal_distribusi'],
                'catatan' => $data['catatan'] ?? null,
            ]);
            $distribusi->items()->delete();
            foreach ($data['items'] as $item) {
                $distribusi->items()->create($item);
            }
            $distribusi->catatRiwayat('Data distribusi diperbarui', 'disiapkan', $request->user());
        });

        return redirect()->route('distribusi.show', $distribusi)->with('success', 'Distribusi diperbarui.');
    }

    public function destroy(Distribusi $distribusi)
    {
        abort_unless($distribusi->status === 'disiapkan', 403, 'Distribusi yang sudah dikirim tidak dapat dihapus.');
        $kode = $distribusi->kode;
        $distribusi->delete();

        return redirect()->route('distribusi.index')->with('success', "Distribusi $kode dihapus dan stok dikembalikan.");
    }

    /** Mengubah status disiapkan -> dikirim. */
    public function kirim(Request $request, Distribusi $distribusi)
    {
        if ($distribusi->status !== 'disiapkan') {
            return back()->with('error', 'Hanya distribusi berstatus Disiapkan yang dapat ditandai dikirim.');
        }
        $distribusi->tandaiDikirim($request->user());

        return back()->with('success', "Distribusi {$distribusi->kode} ditandai Dikirim.");
    }

    public function qrPng(Distribusi $distribusi, QrCodeService $qr)
    {
        return response($qr->png($distribusi->urlKonfirmasi()), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="QR-'.$distribusi->kode.'.png"',
        ]);
    }

    public function label(Distribusi $distribusi, QrCodeService $qr)
    {
        $distribusi->load(['mitra', 'items.jenisBarang']);

        return view('distribusi.label', [
            'd' => $distribusi,
            'qrSvg' => $qr->svg($distribusi->urlKonfirmasi(), 300),
        ]);
    }

    private function validated(Request $request, ?Distribusi $distribusi = null): array
    {
        $data = $request->validate([
            'mitra_id' => ['required', Rule::exists('mitras', 'id')->where('jenis', 'penerima')],
            'tanggal_distribusi' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.jenis_barang_id' => ['required', 'distinct', 'exists:jenis_barangs,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Tambahkan minimal satu barang.',
            'items.*.jenis_barang_id.distinct' => 'Jenis barang tidak boleh dipilih dua kali.',
            'items.*.jenis_barang_id.required' => 'Pilih jenis barang.',
            'items.*.jumlah.required' => 'Jumlah wajib diisi.',
            'items.*.jumlah.min' => 'Jumlah minimal 1.',
            'items.*.jumlah.integer' => 'Jumlah harus angka bulat.',
        ], [
            'mitra_id' => 'penerima',
            'tanggal_distribusi' => 'tanggal distribusi',
        ]);

        // Cek stok per jenis barang.
        $errors = [];
        foreach ($data['items'] as $i => $item) {
            $jenis = JenisBarang::find($item['jenis_barang_id']);
            $stok = $jenis->stokTersedia($distribusi?->id);
            if ($item['jumlah'] > $stok) {
                $errors["items.$i.jumlah"] = "Stok {$jenis->nama} tidak cukup (tersedia $stok {$jenis->satuan}).";
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $data['items'] = array_values($data['items']);

        return $data;
    }
}
