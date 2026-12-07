<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ruangan extends Model
{
    use SoftDeletes;

    public const TIPE = ['kelas', 'lab', 'rapat', 'aula', 'studio'];

    protected $fillable = [
        'gedung_id',
        'kode',
        'nama',
        'lantai',
        'kapasitas',
        'tipe',
        'deskripsi',
        'foto',
    ];

    public function gedung(): BelongsTo
    {
        return $this->belongsTo(Gedung::class);
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_ruangan', 'ruangan_id', 'fasilitas_id')
            ->orderBy('nama');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeFilter(Builder $query, array $filter): Builder
    {
        return $query
            ->when($filter['q'] ?? null, function(Builder $q, string $kata) {
                $q->where(fn(Builder $w) => $w
                    ->where('nama', 'like', "%{$kata}%")
                    ->orWhere('kode', 'like', "%{$kata}%"));
            })
            ->when($filter['gedung'] ?? null, fn(Builder $q, $gedung) => $q->where('gedung_id', $gedung))
            ->when($filter['tipe'] ?? null, fn(Builder $q, $tipe) => $q->where('tipe', $tipe))
            ->when($filter['kapasitas'] ?? null, fn(Builder $q, $min) => $q->where('kapasitas', '>=', (int)$min))
            ->when($filter['fasilitas'] ?? [], function(Builder $q, array $daftar) {
                foreach($daftar as $fasilitasId) {
                    $q->whereHas('fasilitas', fn(Builder $f) => $f->where('fasilitas.id', $fasilitasId));
                }
            });
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('uploads/ruangan/' . $this->foto) : null;
    }

    public function labelTipe(): string
    {
        return __('label.tipe_ruangan.' . $this->tipe);
    }
}
