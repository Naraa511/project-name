<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class); // ← энд ; нэмсэн

    User::create([
        'username' => 'admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'role_id' => 1,
        'status' => 'active',
    ]);
    }
}