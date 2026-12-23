<?php

namespace App\Http\Controllers;

use App\Models;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('home', self::content() + [
            'enrollments' => $request->user()?->enrollments()->with(['course.lessons', 'completedLessons'])->get()->keyBy('course_id') ?? collect(),
        ]);
    }

    /** Also used by `php artisan site:export`. */
    public static function content(): array
    {
        return [
            'projects' => Models\Project::published()->ordered()->get(),
            'skills' => Models\Skill::published()->ordered()->get(),
            'services' => Models\Service::published()->ordered()->get(),
            'courses' => Models\Course::published()->ordered()->withCount('lessons')->get(),
            'certificates' => Models\Certificate::published()->ordered()->get(),
            'testimonials' => Models\Testimonial::published()->ordered()->get(),
            'posts' => Models\Post::published()->ordered()->get(),
        ];
    }
}
