@extends('layouts.site')
@section('title', 'My Courses')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <h1 class="text-3xl font-black font-display">My Courses</h1>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost">Sign Out</button></form>
    </div>

    <div class="grid gap-4">
        @forelse ($enrollments as $enrollment)
            <a href="{{ route('courses.show', $enrollment->course) }}" class="admin-card block hover:border-cyan-400/40">
                <div class="flex justify-between items-center gap-4">
                    <h2 class="font-bold text-lg font-display">{{ $enrollment->course->title }}</h2>
                    @if ($enrollment->isActive())
                        <span class="text-cyan-400 font-mono">{{ $enrollment->progress() }}%</span>
                    @else
                        <span class="badge badge-wait">Waiting for payment</span>
                    @endif
                </div>
                @if ($enrollment->isActive())
                    <div class="h-2 bg-slate-800 rounded-full mt-4 overflow-hidden"><div class="h-full rounded-full {{ $enrollment->course->look('bar') }}" style="width: {{ $enrollment->progress() }}%"></div></div>
                @endif
            </a>
        @empty
            <p class="text-slate-400">You have not joined a course yet. <a href="{{ route('home') }}#courses" class="text-cyan-400">See the courses</a></p>
        @endforelse
    </div>
@endsection
