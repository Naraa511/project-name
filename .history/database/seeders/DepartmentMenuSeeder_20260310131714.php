<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\DepartmentMenu;
use Illuminate\Database\Seeder;

class DepartmentMenuSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::all();

        foreach ($departments as $department) {
            DepartmentMenu::create([
                'name' => 'Нүүр',
                'url' => '/departments/' . $department->id,
                'department_id' => $department->id,
                'parent_id' => null,
                'sort_order' => 1,
                'is_active' => true,
            ]);

            DepartmentMenu::create([
                'name' => 'Програмууд',
                'url' => '/departments/' . $department->id . '/programs',
                'department_id' => $department->id,
                'parent_id' => null,
                'sort_order' => 2,
                'is_active' => true,
            ]);
        }
    }
}