<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class OrmController extends Controller
{
    public function index()
    {
        // Trae todas las relaciones de cursos
        $courses = Course::with('teachers', 'apprentices')->get();
        return response()->json($courses); 
    }
}
