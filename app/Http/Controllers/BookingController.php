<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $semua = $request->user()->bookings()
            ->with('ruangan.gedung')
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->get();

        $disetujui = $semua->where('status', Booking::STATUS_DISETUJUI);
        $ringkasan = [
            'total' => $semua->count(),
            'akan_datang' => $disetujui->filter(fn(Booking $b) => !$b->sudahLewat())->count(),
            'menunggu' => $semua->where('status', Booking::STATUS_MENUNGGU)->filter(fn(Booking $b) => !$b->sudahDimulai())->count(),
            'total_menit' => $disetujui->sum(fn(Booking $b) => $b->durasiMenit()),
        ];

        $hitungStatus = $semua->countBy('status');

        $daftar = in_array($status, Booking::STATUS, true)
            ? $semua->where('status', $status)
            : $semua;

        [$riwayat, $mendatang] = $daftar->partition(fn(Booking $b) => $b->sudahLewat());

        return view('booking.index', [
            'mendatang' => $mendatang->sortBy(fn(Booking $b) => $b->mulaiPada()->timestamp)->values(),
            'riwayat' => $riwayat->values(),
            'ringkasan' => $ringkasan,
            'hitungStatus' => $hitungStatus,
            'statusAktif' => in_array($status, Booking::STATUS, true) ? $status : null,
        ]);
    }

    public function create(Ruangan $ruangan)
    {
        $ruangan->load(['gedung', 'fasilitas']);

        return view('booking.create', [
            'ruangan' => $ruangan,
            'jadwal' => RuanganController::jadwalTujuhHari($ruangan),
            'slotMulai' => slot_jam(Booking::JAM_BUKA, '20:30'),
            'slotSelesai' => slot_jam('07:30', Booking::JAM_TUTUP),
        ]);
    }

    public function store(Request $request, Ruangan $ruangan)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . today()->addDays(60)->toDateString()],
            'jam_mulai' => ['required', 'in:' . implode(',', slot_jam(Booking::JAM_BUKA, '20:30'))],
            'jam_selesai' => ['required', 'in:' . implode(',', slot_jam('07:30', Booking::JAM_TUTUP)), 'after:jam_mulai'],
            'jumlah_peserta' => ['required', 'integer', 'min:1', 'max:' . $ruangan->kapasitas],
            'keperluan' => ['required', 'string', 'min:5', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $tanggal = Carbon::parse($data['tanggal'])->toDateString();
        $mulai = $data['jam_mulai'] . ':00';
        $selesai = $data['jam_selesai'] . ':00';

        if(Carbon::parse("{$tanggal} {$mulai}")->isPast()) {
            return back()->withInput()->withErrors(['jam_mulai' => __('pesan.jam_sudah_lewat')]);
        }

        $bentrok = Booking::disetujui()->bentrok($ruangan->id, $tanggal, $mulai, $selesai)->first();
        if($bentrok) {
            return back()->withInput()->withErrors([
                'jam_mulai' => __('pesan.jadwal_bentrok', ['jam' => $bentrok->rentangJam()]),
            ]);
        }

        $dobel = Booking::menunggu()
            ->where('user_id', $request->user()->id)
            ->bentrok($ruangan->id, $tanggal, $mulai, $selesai)
            ->exists();
        if($dobel) {
            return back()->withInput()->withErrors(['jam_mulai' => __('pesan.pengajuan_dobel')]);
        }

        Booking::create([
            ...$data,
            'tanggal' => $tanggal,
            'jam_mulai' => $mulai,
            'jam_selesai' => $selesai,
            'user_id' => $request->user()->id,
            'ruangan_id' => $ruangan->id,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        return redirect()->route('booking.index')->with('success', __('pesan.pengajuan_terkirim', ['ruangan' => $ruangan->nama]));
    }

    public function cancel(Request $request, Booking $booking)
    {
        if($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if(!$booking->bisaDibatalkan()) {
            return back()->with('error', __('pesan.tidak_bisa_dibatalkan'));
        }

        $booking->update(['status' => Booking::STATUS_DIBATALKAN]);

        return back()->with('success', __('pesan.dibatalkan'));
    }
}
