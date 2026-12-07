<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gedung extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'jumlah_lantai',
        'deskripsi',
    ];

    public function ruangans(): HasMany
    {
        return $this->hasMany(Ruangan::class);
    }
}
