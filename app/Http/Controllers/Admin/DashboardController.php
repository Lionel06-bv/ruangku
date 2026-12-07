<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ruangan;

class DashboardController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['ruangan.gedung', 'user.profile'])->get();
        $disetujui = $bookings->where('status', Booking::STATUS_DISETUJUI);
        $durasi = $disetujui->map(fn(Booking $b) => $b->durasiMenit());

        $ringkasan = [
            'total' => $bookings->count(),
            'menunggu' => $bookings->where('status', Booking::STATUS_MENUNGGU)->filter(fn($b) => !$b->sudahDimulai())->count(),
            'disetujui' => $disetujui->count(),
            'rata_durasi' => $durasi->avg() ?? 0,
            'durasi_terlama' => $durasi->max() ?? 0,
            'total_jam' => round($durasi->sum() / 60),
            'tingkat_setuju' => $bookings->whereIn('status', [Booking::STATUS_DISETUJUI, Booking::STATUS_DITOLAK])->count() > 0
                ? round($disetujui->count() / $bookings->whereIn('status', [Booking::STATUS_DISETUJUI, Booking::STATUS_DITOLAK])->count() * 100)
                : 0,
        ];

        $perStatus = collect(Booking::STATUS)->mapWithKeys(fn($s) => [$s => $bookings->where('status', $s)->count()]);

        $ruanganTerpopuler = $disetujui
            ->groupBy('ruangan_id')
            ->map(fn($grup) => [
                'ruangan' => $grup->first()->ruangan,
                'jumlah' => $grup->count(),
                'menit' => $grup->sum(fn(Booking $b) => $b->durasiMenit()),
            ])
            ->sortByDesc('jumlah')
            ->take(5)
            ->values();

        $perTipePeminjam = $disetujui
            ->groupBy(fn(Booking $b) => $b->user->profile?->tipe_peminjam ?? 'lainnya')
            ->map->count()
            ->sortDesc();

        $perHari = collect(range(1, 7))->mapWithKeys(fn($hari) => [
            $hari => $disetujui->filter(fn(Booking $b) => $b->tanggal->dayOfWeekIso === $hari)->count(),
        ]);

        $menungguTerbaru = Booking::menunggu()
            ->where('tanggal', '>=', today()->toDateString())
            ->with(['ruangan', 'user.profile'])
            ->oldest()
            ->take(5)
            ->get();

        $hariIni = $disetujui
            ->filter(fn(Booking $b) => $b->tanggal->isToday())
            ->sortBy('jam_mulai')
            ->values();

        return view('admin.dashboard', [
            'ringkasan' => $ringkasan,
            'perStatus' => $perStatus,
            'ruanganTerpopuler' => $ruanganTerpopuler,
            'perTipePeminjam' => $perTipePeminjam,
            'perHari' => $perHari,
            'menungguTerbaru' => $menungguTerbaru,
            'hariIni' => $hariIni,
            'jumlahRuangan' => Ruangan::count(),
        ]);
    }
}
