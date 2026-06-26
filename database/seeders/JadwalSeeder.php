<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Dosen;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua NIDN dosen yang tersedia di database secara dinamis
        $dosenNidns = Dosen::pluck('nidn')->toArray();
        
        if (count($dosenNidns) === 0) {
            return;
        }

        $dosen1 = $dosenNidns[0];
        $dosen2 = isset($dosenNidns[1]) ? $dosenNidns[1] : $dosen1;

        // Schedule for Dosen 1
        Jadwal::create([
            'kode_matakuliah' => 'IF123456',
            'nidn' => $dosen1,
            'kelas' => 'IF-D',
            'angkatan' => 2024,
            'hari' => 'Senin',
            'jam' => '08:00:00',
        ]);

        Jadwal::create([
            'kode_matakuliah' => 'IF202401',
            'nidn' => $dosen1,
            'kelas' => 'IF-D',
            'angkatan' => 2024,
            'hari' => 'Selasa',
            'jam' => '10:00:00',
        ]);

        Jadwal::create([
            'kode_matakuliah' => 'IF202404',
            'nidn' => $dosen1,
            'kelas' => 'IF-D',
            'angkatan' => 2024,
            'hari' => 'Rabu',
            'jam' => '13:00:00',
        ]);

        // Schedule for Dosen 2
        Jadwal::create([
            'kode_matakuliah' => 'IF654321',
            'nidn' => $dosen2,
            'kelas' => 'IF-D',
            'angkatan' => 2024,
            'hari' => 'Kamis',
            'jam' => '08:00:00',
        ]);

        Jadwal::create([
            'kode_matakuliah' => 'IF202402',
            'nidn' => $dosen2,
            'kelas' => 'IF-D',
            'angkatan' => 2024,
            'hari' => 'Jumat',
            'jam' => '08:00:00',
        ]);

        Jadwal::create([
            'kode_matakuliah' => 'IF202405',
            'nidn' => $dosen2,
            'kelas' => 'IF-D',
            'angkatan' => 2024,
            'hari' => 'Senin',
            'jam' => '13:00:00',
        ]);
    }
}
