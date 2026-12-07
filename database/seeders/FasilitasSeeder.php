<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitas = [
            ['Proyektor', 'projector'],
            ['AC', 'snow'],
            ['Papan tulis', 'easel'],
            ['Smart TV', 'tv'],
            ['Sound system', 'speaker'],
            ['Mikrofon', 'mic'],
            ['Wi-Fi', 'wifi'],
            ['Komputer', 'pc-display'],
            ['Kamera konferensi', 'camera-video'],
            ['Stopkontak tiap meja', 'plug'],
            ['Meja rapat', 'table'],
            ['Cermin dinding', 'square-half'],
            ['Lampu panggung', 'lightbulb'],
        ];

        foreach($fasilitas as [$nama, $ikon]) {
            Fasilitas::create(['nama' => $nama, 'ikon' => $ikon]);
        }
    }
}
