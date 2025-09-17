<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apprentice extends Model
{
    // Un aprendiz pertenece a un curso
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Un aprendiz puede tener un computador asignado
    public function computer()
    {
        return $this->hasOne(Computer::class);
    }
}
