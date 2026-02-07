<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Kasir;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kasir::create([
            'nama' => 'Admin',
            'email' => 'admin@kasir.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
    }
}
