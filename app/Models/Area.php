<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    // Un área tiene muchos profesores
    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }

    // Un área puede tener muchos cursos
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
