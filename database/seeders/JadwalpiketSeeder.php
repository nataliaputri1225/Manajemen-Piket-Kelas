<?php

namespace Database\Seeders;

use App\Models\Jadwalpiket;
use App\Models\Siswa;
use App\Models\Hari;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalpiketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use an existing Hari (created by HariSeeder) or create one if missing
        $hari = Hari::first();
        if (! $hari) {
            $hari = Hari::create(['nama_hari' => 'Senin']);
        }

        // Use an existing Siswa or create one (and ensure a linked User exists)
        $siswa = Siswa::first();
        if (! $siswa) {
            $user = User::factory()->create([
                'name' => 'Default Siswa',
                'email' => 'siswa@example.test',
            ]);

            $siswa = Siswa::create([
                'nis' => '001',
                'nama' => 'Default Siswa',
                'kelas' => '10A',
                'user_id' => $user->id,
            ]);
        }

        Jadwalpiket::create([
            'siswa_id' => $siswa->id,
            'hari_id' => $hari->id,
        ]);
    }
}
