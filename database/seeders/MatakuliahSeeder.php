<?php

namespace Database\Seeders;

use App\Models\Matakuliah;
use Illuminate\Database\Seeder;

class MatakuliahSeeder extends Seeder
{
    /**
     * Seed the application's matakuliahs.
     */
    public function run(): void
    {
        Matakuliah::create([
            'kode_matakuliah' => 'IF123456',
            'nama_matakuliah' => 'Pemrograman Web II',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF654321',
            'nama_matakuliah' => 'Basis Data Lanjut',
            'sks' => 4,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202401',
            'nama_matakuliah' => 'Algoritma & Struktur Data',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202402',
            'nama_matakuliah' => 'Pemrograman Berorientasi Objek',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202403',
            'nama_matakuliah' => 'Rekayasa Perangkat Lunak',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202404',
            'nama_matakuliah' => 'Jaringan Komputer',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202405',
            'nama_matakuliah' => 'Sistem Operasi',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202406',
            'nama_matakuliah' => 'Kecerdasan Buatan',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202407',
            'nama_matakuliah' => 'Grafika Komputer',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202408',
            'nama_matakuliah' => 'Keamanan Informasi',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202409',
            'nama_matakuliah' => 'Interaksi Manusia & Komputer',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202410',
            'nama_matakuliah' => 'Matematika Diskrit',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202411',
            'nama_matakuliah' => 'Kalkulus I',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202412',
            'nama_matakuliah' => 'Pemrograman Mobile',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202413',
            'nama_matakuliah' => 'Cloud Computing',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202414',
            'nama_matakuliah' => 'Machine Learning',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202415',
            'nama_matakuliah' => 'Analisis & Desain Sistem',
            'sks' => 3,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202416',
            'nama_matakuliah' => 'Etika Profesi',
            'sks' => 2,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202417',
            'nama_matakuliah' => 'Metodologi Penelitian',
            'sks' => 2,
        ]);

        Matakuliah::create([
            'kode_matakuliah' => 'IF202418',
            'nama_matakuliah' => 'Sistem Terdistribusi',
            'sks' => 3,
        ]);
    }
}
