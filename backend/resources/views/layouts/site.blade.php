@php
    $isHome = $static || request()->routeIs('home');
    $base = $isHome ? '' : route('home');
    // On the home page, only link to sections that have something in them.
    $nav = collect(['home' => 'Home', 'about' => 'About', 'skills' => 'Skills', 'portfolio' => 'Portfolio', 'courses' => 'Courses'])
        ->when($isHome, fn ($nav) => $nav->merge(array_filter([
            'certificates' => $certificates->isNotEmpty() ? 'Certificates' : null,
            'testimonials' => $testimonials->isNotEmpty() ? 'Testimonials' : null,
            'blog' => $posts->isNotEmpty() ? 'Blog' : null,
        ])))
        ->merge(['contact' => 'Contact']);
    $user = $static ? null : auth()->user();
    $accountUrl = $static ? null : route(match (true) { ! $user => 'login', $user->isAdmin() => 'admin.dashboard', default => 'account' });
    $accountLabel = match (true) { ! $user => 'Sign In', $user->isAdmin() => 'Dashboard', default => 'My Courses' };
    $pageTitle = trim($__env->yieldContent('title'));
@endphp
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $site['full_name'] }}, {{ $site['job_title'] }}. {{ $site['tagline'] }}">
    <title>{{ $pageTitle ? $pageTitle.' | '.$site['name'] : $site['full_name'].' | '.$site['job_title'] }}</title>
    <link rel="stylesheet" href="{{ $static ? 'css/all.min.css' : asset('fa/css/all.min.css') }}">
    @if ($static)
        <link rel="stylesheet" href="site/app.css">
        <script type="module" src="site/app.js"></script>
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <noscript><style>.reveal-up { opacity: 1; transform: none; }</style></noscript>
</head>
<body class="bg-slate-950 text-white scroll-smooth overflow-x-hidden font-body">
    <div id="scrollProgress" class="fixed top-0 left-0 h-[3px] bg-gradient-to-r from-cyan-400 to-blue-500 z-[60]" style="width:0%"></div>

    @include('partials.header')

    @if ($isHome)
        @yield('content')
    @else
        <main class="min-h-screen pt-28 sm:pt-32 pb-20 bg-grid">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    @endif

    @include('partials.top-button')
    @include('partials.footer')
</body>
</html>
