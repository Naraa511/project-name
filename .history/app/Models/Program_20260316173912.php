<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'department_id',
        'degree_types_id',
        'name',
        'description',
        'image'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }


    public function degreeType()
{
    return $this->belongsTo(DegreeType::class, 'degree_types_id');
}
    public function studyModes()
    {
        return $this->belongsToMany(\App\Models\StudyMode::class,
        'program_study_mode',
        'program_id',
        'study_mode_id'
        )->withTimestamps();;
    }
}