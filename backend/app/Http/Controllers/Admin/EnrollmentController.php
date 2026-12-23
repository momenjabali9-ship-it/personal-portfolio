<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        return view('admin.enrollments', [
            'enrollments' => Enrollment::with(['user', 'course.lessons', 'completedLessons'])->orderByRaw("status = 'pending' desc")->latest()->paginate(20),
        ]);
    }

    public function activate(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->activate();

        return back()->with('success', 'فُتحت الدورة للطالب.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return back()->with('success', 'حُذف الاشتراك.');
    }
}
