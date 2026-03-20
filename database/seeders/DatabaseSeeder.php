<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // ← ЭНЭ МӨР ДУТУУ БАЙСАН
use App\Models\Role;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(DepartmentMenuSeeder::class);
        // User::create([
        //     'name' => 'Nandia',
        //     'email' => 'teacher@example.com','admin@example.com',
        //     'password' => Hash::make('password'),
        //     'role_id' => 2,
        //     'status' => 'active',
        // ]);
    }
}