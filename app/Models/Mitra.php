<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mitra extends Model
{
    protected $fillable = ['nama', 'jenis', 'kategori', 'penanggung_jawab', 'telepon', 'alamat', 'kota'];

    public function barangMasuks(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function distribusis(): HasMany
    {
        return $this->hasMany(Distribusi::class);
    }

    public function scopePemberi($query)
    {
        return $query->where('jenis', 'pemberi');
    }

    public function scopePenerima($query)
    {
        return $query->where('jenis', 'penerima');
    }
}
