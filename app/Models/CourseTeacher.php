<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseTeacher extends Model
{
    // Un registro de esta tabla pertenece a un curso
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Y también pertenece a un profesor
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}