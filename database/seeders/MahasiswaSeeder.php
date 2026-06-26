<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\Dosen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    /**
     * Seed the application's mahasiswas.
     */
    public function run(): void
    {
        // Ambil semua NIDN dosen yang tersedia di database secara dinamis
        $dosenNidns = Dosen::pluck('nidn')->toArray();
        $totalDosen = count($dosenNidns);

        $students = [
            [
                'npm' => '5520124102',
                'nama' => 'Fitri Oktaviani Khoariah',
                'email' => 'okta@unsur.ac.id',
                'kelas' => 'IF-D',
                'angkatan' => 2024,
            ],
            [
                'npm' => '5520124101',
                'nama' => 'Ahmad Fauzi',
                'email' => 'ahmad@unsur.ac.id',
                'kelas' => 'IF-D',
                'angkatan' => 2024,
            ],
            [
                'npm' => '5520124103',
                'nama' => 'Rina Lestari',
                'email' => 'rina@unsur.ac.id',
                'kelas' => 'IF-D',
                'angkatan' => 2024,
            ],
        ];

        foreach ($students as $index => $data) {
            // Tentukan dosen wali secara dinamis menggunakan metode round-robin (bergantian secara merata)
            $nidn = $totalDosen > 0 ? $dosenNidns[$index % $totalDosen] : null;

            $mhs = Mahasiswa::create([
                'npm' => $data['npm'],
                'nidn' => $nidn,
                'nama' => $data['nama'],
                'kelas' => $data['kelas'],
                'angkatan' => $data['angkatan'],
            ]);

            User::create([
                'name' => $mhs->nama,
                'email' => $data['email'],
                'password' => Hash::make('123'),
                'role' => 'mahasiswa',
                'npm' => $mhs->npm,
            ]);
        }
    }
}
