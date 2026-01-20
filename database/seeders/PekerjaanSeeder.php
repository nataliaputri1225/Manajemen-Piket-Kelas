<?php

namespace Database\Seeders;

use App\Models\Pekerjaan;
use Illuminate\Database\Seeder;

class PekerjaanSeeder extends Seeder
{
    public function run(): void
    {
        Pekerjaan::insert([
            ['nama_pekerjaan' => 'Piket MBG'],
            ['nama_pekerjaan' => 'Piket Buang Sampah'],
            ['nama_pekerjaan' => 'Piket Kelas'],
        ]);
    }
}
