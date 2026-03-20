<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role; // ← зөв import

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Role::insert([
        //     ['name' => 'admin', 'created_at' => now(), 'updated_at' => now()],
        //     ['name' => 'teacher', 'created_at' => now(), 'updated_at' => now()],
        // ]);
    }
}