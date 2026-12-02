<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class JenisBarang extends Model
{
    protected $fillable = ['nama', 'satuan', 'keterangan'];

    public function barangMasuks(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function distribusiItems(): HasMany
    {
        return $this->hasMany(DistribusiItem::class);
    }

    /**
     * Rekap per jenis barang: total masuk, total disalurkan, dan stok tersedia.
     */
    public static function rekap()
    {
        return static::query()
            ->select('jenis_barangs.*')
            ->addSelect([
                'total_masuk' => BarangMasuk::selectRaw('COALESCE(SUM(jumlah), 0)')
                    ->whereColumn('jenis_barang_id', 'jenis_barangs.id'),
                'total_keluar' => DistribusiItem::selectRaw('COALESCE(SUM(jumlah), 0)')
                    ->whereColumn('jenis_barang_id', 'jenis_barangs.id'),
                'jumlah_transaksi' => BarangMasuk::selectRaw('COUNT(*)')
                    ->whereColumn('jenis_barang_id', 'jenis_barangs.id'),
            ])
            ->orderBy('nama')
            ->get()
            ->each(function ($j) {
                $j->total_masuk = (int) $j->total_masuk;
                $j->total_keluar = (int) $j->total_keluar;
                $j->stok = $j->total_masuk - $j->total_keluar;
            });
    }

    public function stokTersedia(?int $kecualiDistribusiId = null): int
    {
        $masuk = (int) $this->barangMasuks()->sum('jumlah');
        $keluar = (int) DistribusiItem::where('jenis_barang_id', $this->id)
            ->when($kecualiDistribusiId, fn ($q) => $q->where('distribusi_id', '!=', $kecualiDistribusiId))
            ->sum('jumlah');

        return $masuk - $keluar;
    }
}
