<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentMenu extends Model
{
     protected $fillable = ['department_id', 'name', 'parent_id'];
    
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
        return $this->hasMany(DepartmentMenu::class, 'parent_id');
    }
}
