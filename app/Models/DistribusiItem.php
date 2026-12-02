<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistribusiItem extends Model
{
    protected $fillable = ['distribusi_id', 'jenis_barang_id', 'jumlah'];

    protected function casts(): array
    {
        return ['jumlah' => 'integer'];
    }

    public function distribusi(): BelongsTo
    {
        return $this->belongsTo(Distribusi::class);
    }

    public function jenisBarang(): BelongsTo
    {
        return $this->belongsTo(JenisBarang::class);
    }
}
