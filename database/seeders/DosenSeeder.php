<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    /**
     * Seed the application's dosens.
     */
    public function run(): void
    {
        $dosen1 = Dosen::create([
            'nidn' => '162351267',
            'nama' => 'Lalan Jaelani, S.T, M.Kom',
        ]);

        User::create([
            'name' => $dosen1->nama,
            'email' => 'lalan@unsur.ac.id',
            'password' => Hash::make('123'),
            'role' => 'dosen',
            'nidn' => $dosen1->nidn,
        ]);

        $dosen2 = Dosen::create([
            'nidn' => '1623576123',
            'nama' => 'Tarmin Abdulghani, S.T, M.T',
        ]);

        User::create([
            'name' => $dosen2->nama,
            'email' => $dosen2->nidn . '@unsur.ac.id',
            'password' => Hash::make('123'),
            'role' => 'dosen',
            'nidn' => $dosen2->nidn,
        ]);
    }
}
