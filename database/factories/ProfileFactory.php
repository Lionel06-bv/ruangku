<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    private const ORGANISASI = [
        'Himpunan Mahasiswa Teknik Informatika',
        'Himpunan Mahasiswa Sistem Informasi',
        'UKM Paduan Suara',
        'UKM Fotografi',
        'UKM Robotika',
        'Badan Eksekutif Mahasiswa',
        'UKM Debat Bahasa Inggris',
        'Komunitas Desain Grafis',
    ];

    public function definition(): array
    {
        $tipe = fake()->randomElement([
            Profile::TIPE_MAHASISWA,
            Profile::TIPE_MAHASISWA,
            Profile::TIPE_ORGANISASI,
            Profile::TIPE_ORGANISASI,
            Profile::TIPE_DOSEN,
            Profile::TIPE_ASLAB,
        ]);

        return [
            'nomor_induk' => $this->nomorInduk($tipe),
            'tipe_peminjam' => $tipe,
            'nama_organisasi' => $tipe === Profile::TIPE_ORGANISASI ? fake()->randomElement(self::ORGANISASI) : null,
            'no_hp' => '08' . fake()->numerify('##########'),
        ];
    }

    private function nomorInduk(string $tipe): string
    {
        return match($tipe) {
            Profile::TIPE_DOSEN => 'D' . fake()->unique()->numerify('#######'),
            default => fake()->unique()->numerify('27########'),
        };
    }
}
