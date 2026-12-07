<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Fasilitas;
use App\Models\Gedung;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:50'],
            'gedung' => ['nullable', 'integer', 'exists:gedungs,id'],
            'tipe' => ['nullable', 'in:' . implode(',', Ruangan::TIPE)],
            'kapasitas' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', 'exists:fasilitas,id'],
        ]);

        $ruangan = Ruangan::with(['gedung', 'fasilitas'])
            ->filter($filter)
            ->orderBy('kode')
            ->paginate(9)
            ->withQueryString();

        return view('ruangan.index', [
            'ruangan' => $ruangan,
            'filter' => $filter,
            'daftarGedung' => Gedung::orderBy('kode')->get(),
            'daftarFasilitas' => Fasilitas::orderBy('nama')->get(),
        ]);
    }

    public function show(Ruangan $ruangan)
    {
        $ruangan->load(['gedung', 'fasilitas']);

        return view('ruangan.show', [
            'ruangan' => $ruangan,
            'jadwal' => $this->jadwalTujuhHari($ruangan),
            'ruanganLain' => Ruangan::with(['gedung', 'fasilitas'])
                ->where('id', '!=', $ruangan->id)
                ->where('tipe', $ruangan->tipe)
                ->inRandomOrder()
                ->take(3)
                ->get(),
        ]);
    }

    public static function jadwalTujuhHari(Ruangan $ruangan, int $hari = 7)
    {
        $booking = Booking::disetujui()
            ->where('ruangan_id', $ruangan->id)
            ->whereBetween('tanggal', [today()->toDateString(), today()->addDays($hari - 1)->toDateString()])
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy(fn(Booking $b) => $b->tanggal->toDateString());

        return collect(range(0, $hari - 1))->mapWithKeys(function(int $i) use($booking) {
            $tanggal = today()->addDays($i)->toDateString();

            return [$tanggal => $booking->get($tanggal, collect())];
        });
    }
}
