<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
        ['email' => 'admin@mail.com'], // ini untuk cek apakah sudah ada
        [
            'name' => 'Admin',
            'password' => Hash::make('qwe123')
        ]
    );
    }
}
