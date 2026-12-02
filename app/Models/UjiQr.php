<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UjiQr extends Model
{
    protected $table = 'uji_qrs';

    protected $fillable = ['library', 'media', 'ukuran_cm', 'perangkat', 'terbaca', 'keterangan'];

    protected function casts(): array
    {
        return ['terbaca' => 'boolean', 'ukuran_cm' => 'integer'];
    }
}
