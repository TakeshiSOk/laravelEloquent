<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingCenter extends Model
{
    // Un centro de formación tiene muchas áreas
    public function areas()
    {
        return $this->hasMany(Area::class);
    }

    // Un centro de formación tiene muchos cursos
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
