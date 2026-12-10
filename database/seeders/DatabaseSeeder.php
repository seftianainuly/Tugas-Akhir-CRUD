<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => 'password',
            ],
        );

        $doctors = [
            ['name' => 'dr. Andi Pratama', 'specialization' => 'Penyakit Dalam'],
            ['name' => 'dr. Siti Rahma', 'specialization' => 'Anak'],
            ['name' => 'dr. Budi Santoso', 'specialization' => 'Jantung'],
            ['name' => 'dr. Rina Kusuma', 'specialization' => 'Kulit dan Kelamin'],
            ['name' => 'dr. Dimas Saputra', 'specialization' => 'Gigi'],
        ];

        foreach ($doctors as $doctor) {
            Doctor::firstOrCreate(
                ['name' => $doctor['name']],
                ['specialization' => $doctor['specialization']],
            );
        }
    }
}
