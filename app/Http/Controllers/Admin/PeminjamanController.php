<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', Booking::STATUS_MENUNGGU);
        $status = in_array($status, [...Booking::STATUS, 'semua'], true) ? $status : Booking::STATUS_MENUNGGU;

        $query = Booking::with(['ruangan.gedung', 'user.profile'])
            ->when($request->query('ruangan'), fn($q, $id) => $q->where('ruangan_id', $id))
            ->when($status !== 'semua', fn($q) => $q->where('status', $status));

        $status === Booking::STATUS_MENUNGGU
            ? $query->orderBy('tanggal')->orderBy('jam_mulai')
            : $query->orderByDesc('tanggal')->orderByDesc('jam_mulai');

        $daftar = $query->paginate(12)->withQueryString();

        $daftar->getCollection()->each(function(Booking $b) {
            $b->setRelation('bentrokDengan', $b->status === Booking::STATUS_MENUNGGU
                ? Booking::disetujui()->bentrok($b->ruangan_id, $b->tanggal->toDateString(), $b->jam_mulai, $b->jam_selesai)->with('user')->first()
                : null);
        });

        return view('admin.peminjaman.index', [
            'daftar' => $daftar,
            'statusAktif' => $status,
            'hitung' => Booking::query()->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status'),
            'daftarRuangan' => Ruangan::orderBy('kode')->get(['id', 'kode', 'nama']),
        ]);
    }

    public function approve(Request $request, Booking $booking)
    {
        $request->validate(['catatan_admin' => ['nullable', 'string', 'max:300']]);

        if($booking->status !== Booking::STATUS_MENUNGGU) {
            return back()->with('error', __('pesan.sudah_diproses'));
        }

        if($booking->sudahDimulai()) {
            return back()->with('error', __('pesan.jadwal_lewat_tidak_bisa_disetujui'));
        }

        $tanggal = $booking->tanggal->toDateString();

        $bentrok = Booking::disetujui()
            ->bentrok($booking->ruangan_id, $tanggal, $booking->jam_mulai, $booking->jam_selesai)
            ->first();

        if($bentrok) {
            return back()->with('error', __('pesan.admin_bentrok', ['jam' => $bentrok->rentangJam(), 'nama' => $bentrok->user->name]));
        }

        $ditolakOtomatis = DB::transaction(function() use($booking, $request, $tanggal) {
            $booking->update([
                'status' => Booking::STATUS_DISETUJUI,
                'catatan_admin' => $request->input('catatan_admin'),
                'diproses_pada' => now(),
            ]);

            return Booking::menunggu()
                ->where('id', '!=', $booking->id)
                ->bentrok($booking->ruangan_id, $tanggal, $booking->jam_mulai, $booking->jam_selesai)
                ->update([
                    'status' => Booking::STATUS_DITOLAK,
                    'catatan_admin' => __('pesan.alasan_tolak_otomatis'),
                    'diproses_pada' => now(),
                ]);
        });

        $pesan = __('pesan.disetujui', ['nama' => $booking->user->name]);
        if($ditolakOtomatis > 0) {
            $pesan .= ' ' . trans_choice('pesan.ditolak_otomatis', $ditolakOtomatis, ['n' => $ditolakOtomatis]);
        }

        return back()->with('success', $pesan);
    }

    public function reject(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        if($booking->status !== Booking::STATUS_MENUNGGU) {
            return back()->with('error', __('pesan.sudah_diproses'));
        }

        $booking->update([
            'status' => Booking::STATUS_DITOLAK,
            'catatan_admin' => $data['catatan_admin'],
            'diproses_pada' => now(),
        ]);

        return back()->with('success', __('pesan.ditolak', ['nama' => $booking->user->name]));
    }
}
