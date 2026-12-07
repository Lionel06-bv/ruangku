<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS = [
        self::STATUS_MENUNGGU,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
        self::STATUS_DIBATALKAN,
    ];

    public const JAM_BUKA = '07:00';
    public const JAM_TUTUP = '21:00';

    protected $fillable = [
        'user_id',
        'ruangan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'jumlah_peserta',
        'keperluan',
        'keterangan',
        'status',
        'catatan_admin',
        'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'diproses_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class)->withTrashed();
    }

    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DISETUJUI);
    }

    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    public function scopeBentrok(Builder $query, int $ruanganId, string $tanggal, string $mulai, string $selesai): Builder
    {
        return $query->where('ruangan_id', $ruanganId)
            ->whereDate('tanggal', $tanggal)
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai);
    }

    public function mulaiPada(): Carbon
    {
        return Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->jam_mulai);
    }

    public function selesaiPada(): Carbon
    {
        return Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->jam_selesai);
    }

    public function durasiMenit(): int
    {
        return intval($this->mulaiPada()->diffInMinutes($this->selesaiPada()));
    }

    public function sudahLewat(): bool
    {
        return $this->selesaiPada()->isPast();
    }

    public function sudahDimulai(): bool
    {
        return $this->mulaiPada()->isPast();
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, [self::STATUS_MENUNGGU, self::STATUS_DISETUJUI], true)
            && !$this->sudahDimulai();
    }

    public function statusTampil(): string
    {
        if($this->status === self::STATUS_DISETUJUI && $this->sudahLewat()) {
            return 'selesai';
        }

        if($this->status === self::STATUS_MENUNGGU && $this->sudahDimulai()) {
            return 'kedaluwarsa';
        }

        return $this->status;
    }

    public function rentangJam(): string
    {
        return jam_rk($this->jam_mulai) . ' - ' . jam_rk($this->jam_selesai);
    }
}
