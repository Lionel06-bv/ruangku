<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin RuangKu',
            'email' => 'admin@ruangku.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ])->profile()->create([
            'nomor_induk' => 'ADM0001',
            'tipe_peminjam' => Profile::TIPE_DOSEN,
            'no_hp' => '081200000001',
        ]);

        $demo = [
            ['Nadia Putri Lestari', 'nadia@ruangku.test', Profile::TIPE_MAHASISWA, '2702145501', null],
            ['Raka Pratama', 'raka@ruangku.test', Profile::TIPE_ORGANISASI, '2702198823', 'Himpunan Mahasiswa Teknik Informatika'],
            ['Wulan Sari Hapsari', 'wulan@ruangku.test', Profile::TIPE_DOSEN, 'D0412987', null],
            ['Bima Aditya', 'bima@ruangku.test', Profile::TIPE_ASLAB, '2601330417', null],
        ];

        foreach($demo as [$nama, $email, $tipe, $nomor, $organisasi]) {
            User::create([
                'name' => $nama,
                'email' => $email,
                'password' => 'password',
                'role' => User::ROLE_PEMINJAM,
            ])->profile()->create([
                'nomor_induk' => $nomor,
                'tipe_peminjam' => $tipe,
                'nama_organisasi' => $organisasi,
                'no_hp' => '0812' . fake()->numerify('########'),
            ]);
        }

        User::create([
            'name' => 'Dimas Anggara',
            'email' => 'dimas@ruangku.test',
            'password' => 'password',
            'role' => User::ROLE_PEMINJAM,
        ])->profile()->create([]);

        User::factory()
            ->count(14)
            ->has(Profile::factory())
            ->create(['role' => User::ROLE_PEMINJAM]);
    }
}
