<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['school_id', 'name'];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }

    public function departmentMenus()
    {
        return $this->hasMany(DepartmentMenu::class)
            ->orderBy('parent_id')
            ->orderBy('sort_order');
    }

    public function menus()
    {
        return $this->hasMany(DepartmentMenu::class)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }
}