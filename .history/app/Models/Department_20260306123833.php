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
    public function menus()
    {
        return $this->hasMany(\App\Models\DepartmentMenu::class)->whereNull('parent_id')->orderBy('sort_order');
    }
}