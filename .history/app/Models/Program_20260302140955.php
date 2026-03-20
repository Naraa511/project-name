<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function degreeType()
    {
        return $this->belongsTo(DegreeType::class);
    }
}
