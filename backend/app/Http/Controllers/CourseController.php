<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __invoke(Request $request, Course $course): View
    {
        $enrollment = $request->user()?->enrollments()->with(['course.lessons', 'completedLessons'])->firstWhere('course_id', $course->id);

        // A hidden course stays open to the students who already joined it.
        abort_unless($course->is_published || $enrollment?->isActive() || $request->user()?->isAdmin(), 404);

        return view('courses.show', compact('course', 'enrollment'));
    }
}
