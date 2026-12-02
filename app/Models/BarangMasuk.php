<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class BarangMasuk extends Model
{
    use LogsActivity;

    protected $fillable = ['kode', 'jenis_barang_id', 'mitra_id', 'jumlah', 'tanggal_masuk', 'keterangan', 'user_id'];

    protected function casts(): array
    {
        return ['tanggal_masuk' => 'date', 'jumlah' => 'integer'];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('barang_masuk')
            ->logOnly(['jenis_barang_id', 'mitra_id', 'jumlah', 'tanggal_masuk', 'keterangan'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $e) => match ($e) {
                'created' => 'Barang masuk dicatat',
                'updated' => 'Barang masuk diubah',
                'deleted' => 'Barang masuk dihapus',
                default => $e,
            });
    }

    public function jenisBarang(): BelongsTo
    {
        return $this->belongsTo(JenisBarang::class);
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function kodeBaru(): string
    {
        $prefix = 'BM-'.now()->format('Ym').'-';
        $last = static::where('kode', 'like', $prefix.'%')->orderByDesc('kode')->value('kode');
        $n = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
