<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
    // Un computador pertenece a un aprendiz
    public function apprentice()
    {
        return $this->belongsTo(Apprentice::class);
    }
}
