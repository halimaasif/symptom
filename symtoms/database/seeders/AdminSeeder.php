<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'name' => 'Admin-Medico',
        'email' => 'admin@medico.com',
        'phone' => '03001234567',
        'role' => 'admin',
        'password' => Hash::make('admin123'), // Jo password aap rakhna chahein
    ]);
    }
}
