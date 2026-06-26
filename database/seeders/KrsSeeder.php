<?php

namespace Database\Seeders;

use App\Models\Krs;
use Illuminate\Database\Seeder;

class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // KRS for Fitri Oktaviani Khoariah (5520124102)
        Krs::create([
            'npm' => '5520124102',
            'kode_matakuliah' => 'IF123456',
        ]);

        Krs::create([
            'npm' => '5520124102',
            'kode_matakuliah' => 'IF654321',
        ]);

        Krs::create([
            'npm' => '5520124102',
            'kode_matakuliah' => 'IF202401',
        ]);

        Krs::create([
            'npm' => '5520124102',
            'kode_matakuliah' => 'IF202402',
        ]);

        Krs::create([
            'npm' => '5520124102',
            'kode_matakuliah' => 'IF202404',
        ]);

        // KRS for Ahmad Fauzi (5520124101)
        Krs::create([
            'npm' => '5520124101',
            'kode_matakuliah' => 'IF123456',
        ]);

        Krs::create([
            'npm' => '5520124101',
            'kode_matakuliah' => 'IF654321',
        ]);

        Krs::create([
            'npm' => '5520124101',
            'kode_matakuliah' => 'IF202401',
        ]);

        // KRS for Rina Lestari (5520124103)
        Krs::create([
            'npm' => '5520124103',
            'kode_matakuliah' => 'IF123456',
        ]);

        Krs::create([
            'npm' => '5520124103',
            'kode_matakuliah' => 'IF202402',
        ]);

        Krs::create([
            'npm' => '5520124103',
            'kode_matakuliah' => 'IF202405',
        ]);
    }
}
