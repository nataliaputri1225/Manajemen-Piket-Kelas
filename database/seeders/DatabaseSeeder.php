<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Siswa User',
            'email' => 'siswa@example.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $this->call([
            HariSeeder::class,
            PekerjaanSeeder::class,
            AlatSeeder::class,
            SiswaSeeder::class,
        ]);
    }
}
