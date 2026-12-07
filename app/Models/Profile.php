<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    public const TIPE_MAHASISWA = 'mahasiswa';
    public const TIPE_ORGANISASI = 'organisasi';
    public const TIPE_DOSEN = 'dosen';
    public const TIPE_ASLAB = 'aslab';

    public const TIPE = [
        self::TIPE_MAHASISWA,
        self::TIPE_ORGANISASI,
        self::TIPE_DOSEN,
        self::TIPE_ASLAB,
    ];

    protected $fillable = [
        'nomor_induk',
        'tipe_peminjam',
        'nama_organisasi',
        'no_hp',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function labelTipe(): string
    {
        return $this->tipe_peminjam ? __('label.tipe_peminjam.' . $this->tipe_peminjam) : '-';
    }
}
