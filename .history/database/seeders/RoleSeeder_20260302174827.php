<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
use App\Models\Role;

public function run(): void
{
    Role::insert([
        ['name' => 'admin'],
        ['name' => 'teacher'],
    ]);
}
}
