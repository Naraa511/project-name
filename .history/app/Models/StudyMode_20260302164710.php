<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyMode extends Model
{
    protected $fillable = ['name'];

    public function programs()
    {
        return $this->belongsToMany(\App\Models\Program::class);
    }
}