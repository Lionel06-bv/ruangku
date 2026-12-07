<?php

namespace Database\Seeders;

use App\Models\Gedung;
use Illuminate\Database\Seeder;

class GedungSeeder extends Seeder
{
    public function run(): void
    {
        $gedung = [
            ['A', 'Gedung Arunika', 6, 'Gedung perkuliahan utama. Ruang kelas besar ada di lantai 1 sampai 4, aula di lantai dasar.'],
            ['B', 'Gedung Bentala', 5, 'Rumah bagi laboratorium komputer dan ruang praktikum. Lift ada di sisi timur.'],
            ['C', 'Gedung Cakrawala', 4, 'Ruang rapat, ruang diskusi kecil, dan sekretariat organisasi mahasiswa.'],
            ['D', 'Gedung Dirgantara', 3, 'Studio kreatif, ruang latihan, dan auditorium untuk acara besar.'],
        ];

        foreach($gedung as [$kode, $nama, $lantai, $deskripsi]) {
            Gedung::create([
                'kode' => $kode,
                'nama' => $nama,
                'jumlah_lantai' => $lantai,
                'deskripsi' => $deskripsi,
            ]);
        }
    }
}
