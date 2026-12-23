<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use App\Support\StripeGateway;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(StripeGateway $stripe): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['رسائل جديدة', Message::whereNull('read_at')->count(), route('admin.messages'), 'fa-solid fa-envelope'],
                ['طلبات تنتظر التفعيل', Enrollment::where('status', 'pending')->count(), route('admin.enrollments'), 'fa-solid fa-hourglass-half'],
                ['الطلاب', User::where('role', 'student')->count(), route('admin.enrollments'), 'fa-solid fa-users'],
                ['المشاريع الظاهرة', Project::published()->count(), route('admin.content.index', 'projects'), 'fa-solid fa-diagram-project'],
            ],
            'messages' => Message::latest()->limit(5)->get(),
            'paidWithoutStripe' => ! $stripe->isEnabled() && Course::published()->where('price', '>', 0)->exists(),
        ]);
    }
}
