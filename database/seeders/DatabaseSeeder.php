<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(TanahSeeder::class);
        $this->call(MesinSeeder::class);
        $this->call(GedungSeeder::class);
        $this->call(KirSeeder::class);
        $this->call(IntegritasSeeder::class);
        $this->call(BeritaSeeder::class);

        User::create([
            'name' => 'admin',
            'email' => 'simbada@gmail.com',
            'password' => Hash::make('password123'),
        ]);
    }
}
