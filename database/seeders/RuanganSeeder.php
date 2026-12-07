<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Gedung;
use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    public function run(): void
    {
        $gedung = Gedung::pluck('id', 'kode');
        $fasilitas = Fasilitas::pluck('id', 'nama');

        $ruangan = [
            ['A-101', 'A', 1, 'Aula Arunika', 'aula', 220, ['Proyektor', 'AC', 'Sound system', 'Mikrofon', 'Lampu panggung', 'Wi-Fi'],
                'Aula paling luas di kampus. Kursinya bisa disusun model teater atau dibuat lingkaran untuk acara yang lebih santai.'],
            ['A-204', 'A', 2, 'Ruang Kelas 204', 'kelas', 45, ['Proyektor', 'AC', 'Papan tulis', 'Wi-Fi'],
                'Kelas standar dengan jendela besar menghadap taman. Cahayanya enak untuk diskusi siang hari.'],
            ['A-305', 'A', 3, 'Ruang Kelas 305', 'kelas', 60, ['Proyektor', 'AC', 'Papan tulis', 'Sound system', 'Wi-Fi'],
                'Kelas besar dengan pengeras suara, cocok untuk kelas pengganti atau kuliah tamu.'],
            ['A-402', 'A', 4, 'Ruang Kelas 402', 'kelas', 35, ['Smart TV', 'AC', 'Papan tulis', 'Wi-Fi'],
                'Kelas kecil yang tenang di ujung lorong. Pas untuk belajar kelompok atau kelas tambahan.'],
            ['B-201', 'B', 2, 'Lab Komputer Dasar', 'lab', 40, ['Komputer', 'Proyektor', 'AC', 'Wi-Fi', 'Stopkontak tiap meja'],
                'Empat puluh komputer dengan perangkat lunak perkantoran dan pemrograman dasar sudah terpasang.'],
            ['B-302', 'B', 3, 'Lab Jaringan', 'lab', 30, ['Komputer', 'Proyektor', 'AC', 'Stopkontak tiap meja'],
                'Dilengkapi rak perangkat jaringan untuk praktikum. Mohon jangan membawa makanan ke dalam lab.'],
            ['B-305', 'B', 3, 'Lab Multimedia', 'lab', 30, ['Komputer', 'Smart TV', 'AC', 'Wi-Fi', 'Stopkontak tiap meja'],
                'Komputer berspesifikasi tinggi untuk desain dan penyuntingan video.'],
            ['B-410', 'B', 4, 'Ruang Praktikum Terbuka', 'lab', 50, ['Proyektor', 'AC', 'Wi-Fi', 'Stopkontak tiap meja'],
                'Meja panjang dengan colokan di setiap kursi. Bawa laptop sendiri, ruangannya siap dipakai.'],
            ['C-102', 'C', 1, 'Ruang Rapat Pelita', 'rapat', 16, ['Smart TV', 'AC', 'Meja rapat', 'Kamera konferensi', 'Wi-Fi'],
                'Meja oval untuk enam belas orang dan kamera konferensi untuk rapat hybrid.'],
            ['C-104', 'C', 1, 'Ruang Diskusi Teduh', 'rapat', 8, ['Smart TV', 'AC', 'Meja rapat', 'Papan tulis'],
                'Ruang kecil dengan dinding papan tulis. Favorit untuk konsultasi dan diskusi kelompok kecil.'],
            ['C-210', 'C', 2, 'Ruang Rapat Organisasi', 'rapat', 24, ['Proyektor', 'AC', 'Meja rapat', 'Wi-Fi'],
                'Sering dipakai rapat pengurus organisasi. Kursi bisa ditambah sampai 30 orang.'],
            ['C-305', 'C', 3, 'Ruang Seminar Cakrawala', 'kelas', 80, ['Proyektor', 'AC', 'Sound system', 'Mikrofon', 'Wi-Fi'],
                'Ruang semi auditorium dengan lantai berundak, nyaman untuk seminar dan pelatihan.'],
            ['D-101', 'D', 1, 'Auditorium Dirgantara', 'aula', 300, ['Proyektor', 'AC', 'Sound system', 'Mikrofon', 'Lampu panggung'],
                'Panggung permanen dengan tata cahaya. Untuk acara besar, ajukan minimal satu minggu sebelumnya.'],
            ['D-203', 'D', 2, 'Studio Gerak', 'studio', 25, ['Cermin dinding', 'Sound system', 'AC'],
                'Lantai kayu dan cermin satu sisi dinding. Biasa dipakai latihan tari dan teater.'],
            ['D-205', 'D', 2, 'Studio Musik', 'studio', 12, ['Sound system', 'Mikrofon', 'AC'],
                'Ruang kedap suara dengan drum set dan ampli. Alat musik pribadi boleh dibawa.'],
            ['D-301', 'D', 3, 'Studio Foto dan Podcast', 'studio', 10, ['Lampu panggung', 'Mikrofon', 'AC', 'Kamera konferensi'],
                'Latar foto polos, lampu studio, dan dua mikrofon podcast siap pakai.'],
        ];

        foreach($ruangan as [$kode, $kodeGedung, $lantai, $nama, $tipe, $kapasitas, $daftarFasilitas, $deskripsi]) {
            $baru = Ruangan::create([
                'gedung_id' => $gedung[$kodeGedung],
                'kode' => $kode,
                'nama' => $nama,
                'lantai' => $lantai,
                'kapasitas' => $kapasitas,
                'tipe' => $tipe,
                'deskripsi' => $deskripsi,
            ]);

            $baru->fasilitas()->attach($fasilitas->only($daftarFasilitas)->values());
        }

        Ruangan::create([
            'gedung_id' => $gedung['A'],
            'kode' => 'A-110',
            'nama' => 'Ruang Kelas Lama 110',
            'lantai' => 1,
            'kapasitas' => 30,
            'tipe' => 'kelas',
            'deskripsi' => 'Sedang direnovasi menjadi ruang baca.',
        ])->delete();
    }
}
