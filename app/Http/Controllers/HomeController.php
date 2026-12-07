<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Gedung;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $slotMulai = slot_jam(Booking::JAM_BUKA, '20:30');
        $slotSelesai = slot_jam('07:30', Booking::JAM_TUTUP);
        [$tanggalAwal, $mulaiAwal, $selesaiAwal] = $this->slotSekarang();

        $validator = Validator::make($request->query(), [
            'tanggal' => ['nullable', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['nullable', 'in:' . implode(',', $slotMulai)],
            'jam_selesai' => ['nullable', 'in:' . implode(',', $slotSelesai), 'after:jam_mulai'],
            'gedung' => ['nullable', 'integer', 'exists:gedungs,id'],
            'tipe' => ['nullable', 'in:' . implode(',', Ruangan::TIPE)],
            'kapasitas' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        $input = $validator->fails() ? [] : $validator->validated();
        $pakaiInput = isset($input['tanggal'], $input['jam_mulai'], $input['jam_selesai']);

        $tanggal = $pakaiInput ? Carbon::parse($input['tanggal'])->toDateString() : $tanggalAwal;
        $mulai = $pakaiInput ? $input['jam_mulai'] : $mulaiAwal;
        $selesai = $pakaiInput ? $input['jam_selesai'] : $selesaiAwal;

        $ruangan = Ruangan::with(['gedung', 'fasilitas'])
            ->filter($input)
            ->orderBy('kode')
            ->get();

        $terpakai = Booking::disetujui()
            ->whereIn('ruangan_id', $ruangan->pluck('id'))
            ->whereDate('tanggal', $tanggal)
            ->where('jam_mulai', '<', $selesai . ':00')
            ->where('jam_selesai', '>', $mulai . ':00')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('ruangan_id');

        $hasil = $ruangan->map(fn(Ruangan $r) => [
            'ruangan' => $r,
            'bentrok' => $terpakai->get($r->id, collect()),
        ]);

        $jumlahTersedia = $hasil->filter(fn($h) => $h['bentrok']->isEmpty())->count();

        if(!empty($input['tersedia'])) {
            $hasil = $hasil->filter(fn($h) => $h['bentrok']->isEmpty())->values();
        }

        return view('home', [
            'hasil' => $hasil,
            'jumlahRuangan' => $ruangan->count(),
            'jumlahTersedia' => $jumlahTersedia,
            'tanggal' => $tanggal,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'saatIni' => !$pakaiInput,
            'input' => $input,
            'filterSalah' => $validator->fails(),
            'slotMulai' => $slotMulai,
            'slotSelesai' => $slotSelesai,
            'daftarGedung' => Gedung::orderBy('kode')->get(),
        ]);
    }

    private function slotSekarang(): array
    {
        $sekarang = now();
        $mulai = $sekarang->copy()->setSecond(0)->minute($sekarang->minute < 30 ? 0 : 30);

        if($sekarang->format('H:i') < Booking::JAM_BUKA) {
            $mulai = $sekarang->copy()->setTimeFromTimeString(Booking::JAM_BUKA);
        }

        if($mulai->format('H:i') > '20:30') {
            $besok = today()->addDay();

            return [$besok->toDateString(), '08:00', '10:00'];
        }

        $selesai = $mulai->copy()->addHours(2);
        $batas = $mulai->copy()->setTimeFromTimeString(Booking::JAM_TUTUP);

        return [$mulai->toDateString(), $mulai->format('H:i'), min($selesai, $batas)->format('H:i')];
    }
}
