@extends('layouts.site')
@section('title', 'Sign In')

@section('content')
    <form method="post" action="{{ route('login') }}" class="admin-card max-w-md mx-auto !p-6 sm:!p-8">
        @csrf
        <h1 class="text-2xl sm:text-3xl font-bold mb-6 font-display">Sign In</h1>
        @include('auth._field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'username'])
        @include('auth._field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'current-password'])
        <label class="flex items-center gap-2 text-sm text-slate-300 mb-4"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="course-btn mt-2">Sign In</button>
        <p class="mt-5 text-sm text-slate-400 flex justify-between gap-4">
            <a href="{{ route('register') }}" class="hover:text-cyan-400">Create an account</a>
            <a href="{{ route('password.request') }}" class="hover:text-cyan-400">Forgot password?</a>
        </p>
    </form>
@endsection
