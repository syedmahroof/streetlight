<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'     => 'Demo Citizen',
            'email'    => 'citizen@example.com',
            'password' => Hash::make('password'),
            'role'     => 'citizen',
        ]);

        $this->call([
            DistrictSeeder::class,
            CategorySeeder::class,
            RepresentativeSeeder::class,
            ComplaintSeeder::class,
            RepresentativeWorkSeeder::class,
        ]);
    }
}
