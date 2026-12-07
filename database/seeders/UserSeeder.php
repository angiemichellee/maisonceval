<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    // bikin 1 akun admin untuk login ke /admin
    public function run(): void
    {
        User::create([
            'name' => 'Admin Maison Céval',
            'username' => env('ADMIN_USERNAME'),
            'email' => 'admin@maisonceval.com',
            'password' => Hash::make(env('ADMIN_PASSWORD')), // password disimpan dalam bentuk hash
            'role' => 'admin',
        ]);
    }
}
