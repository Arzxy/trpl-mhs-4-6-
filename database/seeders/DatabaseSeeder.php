<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        User::create([
            'name_user' => "Malik Ridwan Kamil",
            'email' => "malikRK@gmail.com",
            'no_telp' => "082471244185",
            'Alamat' => "Jl. Raya No. 123, Bandung Barat",
            'role' => "Member",
            'password' => Hash::make('malik123'),
        ]);
    }
}
