@extends('layouts.site')
@section('title', $post->title)

@section('content')
    <article>
        @if ($post->tag)<span class="tag inline-block mb-4">{{ $post->tag }}</span>@endif
        <h1 class="text-3xl sm:text-4xl font-black font-display leading-tight mb-3" dir="auto">{{ $post->title }}</h1>
        <p class="text-sm text-slate-500 font-mono mb-8">{{ $post->created_at->format('M j, Y') }} · {{ $post->minutes() }} min read</p>
        <div class="article" dir="auto">{!! $post->html() !!}</div>
        <a href="{{ route('home') }}#blog" class="inline-block mt-10 text-cyan-400 font-semibold">All articles</a>
    </article>
@endsection
