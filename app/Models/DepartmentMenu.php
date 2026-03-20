<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentMenu extends Model
{
    protected $fillable = [
        'name',
        'url',
        'department_id',
        'parent_id',
        'sort_order',
        'is_active',
        'content',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function parent()
    {
        return $this->belongsTo(DepartmentMenu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(DepartmentMenu::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }
}