<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    // Un profesor pertenece a un área
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    // Un profesor dicta muchos cursos
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
