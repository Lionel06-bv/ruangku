<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            GedungSeeder::class,
            FasilitasSeeder::class,
            RuanganSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
