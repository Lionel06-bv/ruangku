<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Profile;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class BookingSeeder extends Seeder
{
    private const BLOK_JAM = [
        ['07:30', '09:30'], ['08:00', '10:00'], ['09:00', '11:00'], ['10:00', '12:00'],
        ['10:30', '12:00'], ['13:00', '15:00'], ['13:00', '14:30'], ['14:00', '16:00'],
        ['15:30', '17:30'], ['16:00', '18:00'], ['18:30', '20:30'], ['19:00', '21:00'],
    ];

    private const KEPERLUAN = [
        Profile::TIPE_MAHASISWA => [
            'Belajar kelompok untuk UAS Statistika',
            'Latihan presentasi tugas akhir semester',
            'Diskusi proyek aplikasi kelompok',
            'Simulasi sidang proposal',
            'Kerja kelompok mata kuliah Interaksi Manusia dan Komputer',
        ],
        Profile::TIPE_ORGANISASI => [
            'Rapat koordinasi panitia Dies Natalis',
            'Open recruitment pengurus baru',
            'Latihan rutin paduan suara',
            'Workshop desain untuk anggota baru',
            'Rapat evaluasi program kerja bulanan',
            'Gladi bersih pentas seni',
        ],
        Profile::TIPE_DOSEN => [
            'Kelas pengganti Basis Data',
            'Konsultasi skripsi bersama mahasiswa bimbingan',
            'Rapat dosen program studi',
            'Kuliah tamu tentang keamanan siber',
        ],
        Profile::TIPE_ASLAB => [
            'Persiapan praktikum Pemrograman Web',
            'Briefing asisten sebelum praktikum',
            'Instalasi ulang perangkat lunak lab',
            'Kelas tambahan praktikum Struktur Data',
        ],
    ];

    private const ALASAN_TOLAK = [
        'Ruangan dipakai untuk ujian pada jam tersebut.',
        'Jumlah peserta terlalu banyak untuk ruangan ini, coba ruangan yang lebih besar.',
        'Mohon lengkapi keperluan acara dengan lebih jelas lalu ajukan ulang.',
        'Ruangan sedang dalam perawatan rutin.',
    ];

    private array $terpakai = [];

    public function run(): void
    {
        $ruangan = Ruangan::all();
        $peminjam = User::with('profile')
            ->where('role', User::ROLE_PEMINJAM)
            ->get()
            ->filter(fn(User $u) => $u->profilLengkap())
            ->values();

        $hariIni = Carbon::today();

        for($offset = -21; $offset <= 14; $offset++) {
            $tanggal = $hariIni->copy()->addDays($offset);
            $akhirPekan = $tanggal->isWeekend();

            foreach($ruangan as $r) {
                $jumlah = fake()->randomElement($akhirPekan ? [0, 0, 0, 1] : [0, 0, 1, 1, 1, 2]);
                if($offset === 0) {
                    $jumlah = max($jumlah, fake()->numberBetween(1, 2));
                }

                for($i = 0; $i < $jumlah; $i++) {
                    $blok = $this->cariBlokKosong($r->id, $tanggal);
                    if(!$blok) {
                        break;
                    }

                    $this->buatBooking($r, $peminjam->random(), $tanggal, $blok, $this->tentukanStatus($offset));
                }
            }
        }

        $this->contohUntukDemo($ruangan, $hariIni);
    }

    private function tentukanStatus(int $offset): string
    {
        $angka = fake()->numberBetween(1, 100);

        if($offset <= 0) {
            return match(true) {
                $offset === 0, $angka <= 80 => Booking::STATUS_DISETUJUI,
                $angka <= 90 => Booking::STATUS_DITOLAK,
                default => Booking::STATUS_DIBATALKAN,
            };
        }

        return match(true) {
            $angka <= 68 => Booking::STATUS_DISETUJUI,
            $angka <= 90 => Booking::STATUS_MENUNGGU,
            default => Booking::STATUS_DIBATALKAN,
        };
    }

    private function cariBlokKosong(int $ruanganId, Carbon $tanggal): ?array
    {
        $kunci = $ruanganId . '@' . $tanggal->toDateString();
        $sudah = $this->terpakai[$kunci] ?? [];

        foreach(collect(self::BLOK_JAM)->shuffle() as [$mulai, $selesai]) {
            $bentrok = collect($sudah)->contains(fn($b) => $mulai < $b[1] && $selesai > $b[0]);
            if(!$bentrok) {
                $this->terpakai[$kunci][] = [$mulai, $selesai];

                return [$mulai, $selesai];
            }
        }

        return null;
    }

    private function buatBooking(Ruangan $ruangan, User $user, Carbon $tanggal, array $blok, string $status): Booking
    {
        $tipe = $user->profile->tipe_peminjam;
        $diajukan = $tanggal->copy()->subDays(fake()->numberBetween(2, 9))->setTime(fake()->numberBetween(8, 20), fake()->randomElement([0, 15, 30, 45]));
        if($diajukan->isFuture()) {
            $diajukan = now()->subHours(fake()->numberBetween(2, 30));
        }

        return Booking::create([
            'user_id' => $user->id,
            'ruangan_id' => $ruangan->id,
            'tanggal' => $tanggal->toDateString(),
            'jam_mulai' => $blok[0] . ':00',
            'jam_selesai' => $blok[1] . ':00',
            'jumlah_peserta' => max(2, (int)round($ruangan->kapasitas * fake()->randomFloat(2, 0.3, 0.9))),
            'keperluan' => fake()->randomElement(self::KEPERLUAN[$tipe]),
            'keterangan' => fake()->boolean(35) ? 'Mohon kunci ruangan disiapkan 15 menit sebelum mulai.' : null,
            'status' => $status,
            'catatan_admin' => $status === Booking::STATUS_DITOLAK ? fake()->randomElement(self::ALASAN_TOLAK) : null,
            'diproses_pada' => in_array($status, [Booking::STATUS_DISETUJUI, Booking::STATUS_DITOLAK], true)
                ? $diajukan->copy()->addHours(fake()->numberBetween(2, 20))
                : null,
            'created_at' => $diajukan,
            'updated_at' => $diajukan,
        ]);
    }

    private function contohUntukDemo(Collection $ruangan, Carbon $hariIni): void
    {
        $pelita = $ruangan->firstWhere('kode', 'C-102');
        $tanggal = $hariIni->copy()->addDays(3);

        Booking::where('ruangan_id', $pelita->id)
            ->whereDate('tanggal', $tanggal)
            ->where('jam_mulai', '<', '12:00:00')
            ->where('jam_selesai', '>', '10:00:00')
            ->delete();

        $raka = User::where('email', 'raka@ruangku.test')->first();
        $nadia = User::where('email', 'nadia@ruangku.test')->first();

        foreach([[$raka, 'Rapat koordinasi panitia Dies Natalis', 14], [$nadia, 'Diskusi proyek aplikasi kelompok', 6]] as [$user, $keperluan, $peserta]) {
            Booking::create([
                'user_id' => $user->id,
                'ruangan_id' => $pelita->id,
                'tanggal' => $tanggal->toDateString(),
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '12:00:00',
                'jumlah_peserta' => $peserta,
                'keperluan' => $keperluan,
                'status' => Booking::STATUS_MENUNGGU,
                'created_at' => now()->subHours(fake()->numberBetween(3, 20)),
            ]);
        }

        $lab = $ruangan->firstWhere('kode', 'A-402');
        foreach([[5, ['13:00', '15:00'], Booking::STATUS_DISETUJUI], [6, ['09:00', '11:00'], Booking::STATUS_DITOLAK]] as [$hari, $blok, $status]) {
            $tgl = $hariIni->copy()->addDays($hari);
            Booking::where('ruangan_id', $lab->id)->whereDate('tanggal', $tgl)
                ->where('jam_mulai', '<', $blok[1] . ':00')->where('jam_selesai', '>', $blok[0] . ':00')->delete();
            $this->buatBooking($lab, $nadia, $tgl, $blok, $status);
        }
    }
}
