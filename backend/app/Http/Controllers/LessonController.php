<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, Lesson $lesson): View|RedirectResponse
    {
        abort_unless($lesson->course_id === $course->id, 404);
        $enrollment = $this->enrollment($request, $course);

        if (! $enrollment && ! $request->user()->isAdmin()) {
            return redirect()->route('courses.show', $course)->with('error', 'Join the course to open its lessons.');
        }

        return view('courses.lesson', ['course' => $course, 'lesson' => $lesson, 'enrollment' => $enrollment, 'lessons' => $course->lessons]);
    }

    public function complete(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->course_id === $course->id, 404);
        $enrollment = $this->enrollment($request, $course) ?? abort(403);
        $enrollment->completedLessons()->syncWithoutDetaching([$lesson->id]);

        $next = $course->lessons->skipUntil(fn ($l) => $l->id === $lesson->id)->skip(1)->first();

        return $next
            ? redirect()->route('lessons.show', [$course, $next])
            : redirect()->route('courses.show', $course)->with('success', 'Lesson completed. You reached the end of the course.');
    }

    private function enrollment(Request $request, Course $course): ?Enrollment
    {
        return $request->user()->enrollments()->with('completedLessons')->where('course_id', $course->id)->where('status', 'active')->first();
    }
}
