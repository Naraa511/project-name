<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyMode extends Model
{
    protected $fillable = ['name'];

    public function programs()
    {
        return $this->belongsToMany(\App\Models\Program::class,
            'program_study_mode',
            'study_mode_id',
            'program_id'
        )->withTimestamps();
    }
}