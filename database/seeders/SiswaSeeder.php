<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use the seeded siswa user
        $user = User::where('email', 'siswa@example.test')->first();

        Siswa::create([
            'nis' => '001',
            'nama' => 'Andi Wijaya',
            'kelas' => '10A',
            'user_id' => $user->id,
            'hari_id' => 1,
            'pekerjaan_id' => 1,
        ]);
    }
}
