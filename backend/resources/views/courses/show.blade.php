@extends('layouts.site')
@section('title', $course->title)

@section('content')
    @php
        $open = $enrollment?->isActive() || auth()->user()?->isAdmin();
        $done = $enrollment?->completedLessons->pluck('id') ?? collect();
        $next = $course->lessons->first(fn ($lesson) => ! $done->contains($lesson->id));
    @endphp

    @if (request('payment') === 'done' && ! $enrollment?->isActive())
        <p role="status" class="mb-6 rounded-xl border border-cyan-500/40 bg-cyan-500/10 text-cyan-200 px-4 py-3 text-sm">Your payment is being confirmed. Refresh this page in a moment.</p>
    @endif

    <div class="project-card mb-8">
        <div class="course-cover bg-gradient-to-br {{ $course->look('cover') }}"><i class="{{ $course->icon }}"></i></div>
        <div class="p-6 sm:p-8">
            <h1 class="text-3xl sm:text-4xl font-black font-display mb-3">{{ $course->title }}</h1>
            <p class="text-slate-300 mb-6" dir="auto">{{ $course->description }}</p>

            @if ($enrollment?->isActive())
                <div class="flex justify-between text-sm mb-2"><span>Progress</span><span>{{ $enrollment->progress() }}%</span></div>
                <div class="h-3 bg-slate-800 rounded-full overflow-hidden mb-6"><div class="h-full rounded-full {{ $course->look('bar') }}" style="width: {{ $enrollment->progress() }}%"></div></div>
                @if ($next)
                    <a href="{{ route('lessons.show', [$course, $next]) }}" class="btn">{{ $done->isEmpty() ? 'Start Course' : 'Continue' }}</a>
                @elseif ($course->lessons->isNotEmpty())
                    <p class="text-emerald-400 font-semibold">You completed this course.</p>
                @endif
            @else
                <div class="flex flex-wrap items-center gap-5">
                    <span class="text-2xl font-bold text-cyan-400 font-mono">{{ $course->priceLabel() }}</span>
                    @guest
                        <a href="{{ route('register') }}" class="btn">Create an Account to Join</a>
                        <a href="{{ route('login') }}" class="text-cyan-400 text-sm">Sign in</a>
                    @else
                        <form method="post" action="{{ route('courses.enroll', $course) }}">@csrf<button class="btn">{{ $course->isFree() ? 'Join for Free' : ($enrollment ? 'Try Payment Again' : 'Join Course') }}</button></form>
                        @if ($enrollment)<span class="badge badge-wait">Waiting for payment</span>@endif
                    @endguest
                </div>
            @endif
        </div>
    </div>

    <h2 class="text-xl font-bold font-display mb-4">Lessons</h2>
    <ol class="grid gap-3">
        @forelse ($course->lessons as $lesson)
            <li class="admin-card !py-4 flex items-center gap-4">
                <i class="fa-solid {{ $done->contains($lesson->id) ? 'fa-circle-check text-emerald-400' : ($open ? 'fa-circle-play text-cyan-400' : 'fa-lock text-slate-600') }}"></i>
                @if ($open)
                    <a href="{{ route('lessons.show', [$course, $lesson]) }}" class="flex-1 hover:text-cyan-400" dir="auto">{{ $lesson->title }}</a>
                @else
                    <span class="flex-1 text-slate-300" dir="auto">{{ $lesson->title }}</span>
                @endif
            </li>
        @empty
            <li class="text-slate-400">Lessons are being prepared.</li>
        @endforelse
    </ol>
@endsection
