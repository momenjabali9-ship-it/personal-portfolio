@extends('layouts.site')
@section('title', $lesson->title)

@section('content')
    <a href="{{ route('courses.show', $course) }}" class="text-cyan-400 text-sm">{{ $course->title }}</a>
    <h1 class="text-2xl sm:text-3xl font-bold font-display mt-3 mb-6" dir="auto">{{ $lesson->title }}</h1>

    @if ($lesson->youtubeId())
        <iframe class="w-full aspect-video rounded-2xl mb-8" src="https://www.youtube-nocookie.com/embed/{{ $lesson->youtubeId() }}" title="{{ $lesson->title }}" loading="lazy" allowfullscreen></iframe>
    @elseif ($lesson->video_url)
        <a href="{{ $lesson->video_url }}" target="_blank" rel="noopener" class="btn mb-8"><i class="fa-solid fa-play"></i> Watch the video</a>
    @endif

    <div class="admin-card !p-6 sm:!p-8">
        @if (filled($lesson->body))
            <div class="article" dir="auto">{!! $lesson->html() !!}</div>
        @elseif (! $lesson->video_url)
            <p class="text-slate-400">This lesson is being prepared.</p>
        @endif
    </div>

    @if ($enrollment)
        <form method="post" action="{{ route('lessons.complete', [$course, $lesson]) }}" class="mt-6">
            @csrf
            <button class="completeBtn">{{ $enrollment->completedLessons->contains($lesson) ? 'Next Lesson' : 'Complete Lesson' }}</button>
        </form>
    @endif
@endsection
