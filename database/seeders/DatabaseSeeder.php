<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DosenSeeder::class,
            MatakuliahSeeder::class,
            MahasiswaSeeder::class,
            JadwalSeeder::class,
            KrsSeeder::class,
        ]);
    }
}
