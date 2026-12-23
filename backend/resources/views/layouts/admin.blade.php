<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title') | لوحة التحكم</title>
    <link rel="stylesheet" href="{{ asset('fa/css/all.min.css') }}">
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-950 text-white font-body">
    <div class="lg:flex min-h-screen">
        <aside class="lg:w-64 shrink-0 bg-slate-900 border-b lg:border-b-0 lg:border-l border-slate-800 p-4">
            <details class="group" id="adminMenu" open>
                <summary class="flex justify-between items-center px-3 py-2 mb-2 font-bold text-lg lg:pointer-events-none list-none cursor-pointer">
                    لوحة التحكم <i class="fa-solid fa-bars lg:hidden"></i>
                </summary>
                <nav class="grid gap-1">
                    @php($type ??= null)
                    <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge w-5"></i> الرئيسية</a>
                    <a href="{{ route('admin.messages') }}" class="admin-link {{ request()->routeIs('admin.messages*') ? 'active' : '' }}"><i class="fa-solid fa-envelope w-5"></i> الرسائل</a>
                    <a href="{{ route('admin.enrollments') }}" class="admin-link {{ request()->routeIs('admin.enrollments') ? 'active' : '' }}"><i class="fa-solid fa-users w-5"></i> الاشتراكات</a>
                    <hr class="border-slate-800 my-2">
                    @foreach (\App\Support\AdminResources::all() as $key => $item)
                        <a href="{{ route('admin.content.index', $key) }}" class="admin-link {{ $type === $key ? 'active' : '' }}"><i class="{{ $item['icon'] }} w-5"></i> {{ $item['title'] }}</a>
                    @endforeach
                    <hr class="border-slate-800 my-2">
                    <a href="{{ route('admin.settings') }}" class="admin-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="fa-solid fa-gear w-5"></i> النبذة والروابط</a>
                    <a href="{{ route('home') }}" class="admin-link"><i class="fa-solid fa-arrow-up-right-from-square w-5"></i> عرض الموقع</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="admin-link w-full"><i class="fa-solid fa-right-from-bracket w-5"></i> خروج</button></form>
                </nav>
            </details>
            <script>if (innerWidth < 1024) document.getElementById('adminMenu').open = false;</script>
        </aside>

        <main class="flex-1 min-w-0 p-4 sm:p-8">
            <div class="max-w-5xl mx-auto">
                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                    <h1 class="text-2xl font-bold">@yield('title')</h1>
                    @yield('action')
                </div>
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
