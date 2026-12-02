<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class Distribusi extends Model
{
    public const STATUS = [
        'disiapkan' => 'Disiapkan',
        'dikirim' => 'Dikirim',
        'diterima' => 'Diterima',
        'bermasalah' => 'Bermasalah',
    ];

    protected $fillable = [
        'kode', 'token', 'mitra_id', 'tanggal_distribusi', 'status', 'catatan',
        'dikirim_at', 'dikonfirmasi_at', 'nama_pengonfirmasi', 'catatan_penerima', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_distribusi' => 'date',
            'dikirim_at' => 'datetime',
            'dikonfirmasi_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Distribusi $d) {
            $d->token ??= (string) Str::uuid();
            $d->kode ??= static::kodeBaru();
            $d->status ??= 'disiapkan';
        });
    }

    public function getRouteKeyName(): string
    {
        return 'kode';
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DistribusiItem::class);
    }

    public static function kodeBaru(): string
    {
        $prefix = 'DST-'.now()->format('Ym').'-';
        $last = static::where('kode', 'like', $prefix.'%')->orderByDesc('kode')->value('kode');
        $n = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }

    /** Tautan yang dimuat di dalam QR Code. */
    public function urlKonfirmasi(): string
    {
        return route('konfirmasi.show', $this->token);
    }

    public function totalBarang(): int
    {
        return (int) $this->items->sum('jumlah');
    }

    public function sudahDikonfirmasi(): bool
    {
        return in_array($this->status, ['diterima', 'bermasalah'], true);
    }

    public function riwayat()
    {
        return Activity::query()
            ->where('subject_type', $this->getMorphClass())
            ->where('subject_id', $this->id)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
    }

    /**
     * Mencatat perubahan status ke activity log (Spatie Activitylog).
     */
    public function catatRiwayat(string $keterangan, ?string $statusLama, ?User $oleh = null, array $tambahan = []): void
    {
        $log = activity('distribusi')
            ->performedOn($this)
            ->withProperties(array_merge([
                'status_lama' => $statusLama,
                'status_baru' => $this->status,
            ], $tambahan));

        if ($oleh) {
            $log->causedBy($oleh);
        }

        $log->log($keterangan);
    }

    public function tandaiDikirim(User $oleh): void
    {
        $lama = $this->status;
        $this->update(['status' => 'dikirim', 'dikirim_at' => now()]);
        $this->catatRiwayat('Barang dikirim ke penerima', $lama, $oleh);
    }

    public function konfirmasiDiterima(string $nama): void
    {
        $lama = $this->status;
        $this->update([
            'status' => 'diterima',
            'dikonfirmasi_at' => now(),
            'nama_pengonfirmasi' => $nama,
        ]);
        $this->catatRiwayat('Penerimaan dikonfirmasi oleh penerima', $lama, null, ['oleh' => $nama]);
    }

    public function laporkanBermasalah(string $nama, string $catatan): void
    {
        $lama = $this->status;
        $this->update([
            'status' => 'bermasalah',
            'dikonfirmasi_at' => now(),
            'nama_pengonfirmasi' => $nama,
            'catatan_penerima' => $catatan,
        ]);
        $this->catatRiwayat('Penerima melaporkan barang tidak sesuai', $lama, null, ['oleh' => $nama, 'catatan' => $catatan]);
    }
}
