<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Support\StripeGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /** Free courses open at once. Paid ones open after Stripe confirms, or after the owner approves. */
    public function __invoke(Request $request, Course $course, StripeGateway $stripe): RedirectResponse
    {
        abort_unless($course->is_published, 404);

        $enrollment = $request->user()->enrollments()->firstOrCreate(['course_id' => $course->id], ['status' => 'pending']);

        if ($enrollment->isActive()) {
            return back()->with('success', 'You already joined this course.');
        }

        if ($course->isFree()) {
            $enrollment->activate(0);

            return back()->with('success', 'You joined the course. Enjoy learning!');
        }

        $enrollment->update(['amount' => $course->price]);

        if (! $stripe->isEnabled()) {
            return back()->with('success', 'Your request was received. I will email you to arrange the payment.');
        }

        try {
            $session = $stripe->checkout($enrollment);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'The payment page could not be opened. Please try again later.');
        }

        $enrollment->update(['stripe_session_id' => $session['id']]);

        return redirect()->away($session['url']);
    }
}
