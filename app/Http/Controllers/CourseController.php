<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;

class CourseController extends Controller
{
    public function course_addform(CourseRequest $request)
    {
        $course = new Course;
        $course->course_name = $request->course_name;
        $course->description = $request->description;
        $course->save();

        return ['id' => $course->id];
    }

    public function course_delete(Course $course)
    {
        $course->course_name = 'зал удален';
        $course->save();

        return ['message' => 'ok'];
    }

    public function course_edit(Course $course)
    {
        return $course;
    }

    public function course_editform(CourseRequest $request, Course $course)
    {
        $course->course_name = $request->course_name;
        $course->description = $request->description;
        $course->save();

        return ['id' => $course->id];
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
