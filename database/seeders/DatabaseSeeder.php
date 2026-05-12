<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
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
            'name' => 'HRD Sistem',
            'email' => 'admin@perusahaan.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        for ($i = 1; $i <= 15; $i++) {
            User::create([
                'name' => 'Karyawan Ke-' . $i,
                'email' => 'pekerja' . $i . '@perusahaan.com',
                'password' => Hash::make('12345678'),
                'role' => 'karyawan',
                'age' => rand(22, 45),
                'length_of_work' => rand(1, 10) . ' Tahun'
            ]);
        }
    }
}
