<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;
use App\Models\Apprentice;

class Course extends Model
{
    use HasFactory;

    // Relación con profesores (muchos a muchos)
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'course_teachers'); 
        // 'course_teachers' es la tabla pivote
    }

    // Relación con aprendices (muchos a muchos)
    public function apprentices()
    {
        return $this->belongsToMany(Apprentice::class, 'apprentice_course'); 
        // 'apprentice_course' es la tabla pivote
    }
}
