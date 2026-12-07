<?php

namespace App\Http\Controllers;

use App\Models\Course;

class DashboardController extends Controller
{
    public function courses()
    {
        $courses = Course::all();

        return $courses;
    }

    public function create()
    {
        //
    }

    public function edit(Course $course)
    {
        //
    }
}
