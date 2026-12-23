@extends('layouts.site')
@section('title', 'Create Account')

@section('content')
    <form method="post" action="{{ route('register') }}" class="admin-card max-w-md mx-auto !p-6 sm:!p-8">
        @csrf
        <h1 class="text-2xl sm:text-3xl font-bold mb-6 font-display">Create Account</h1>
        @include('auth._field', ['name' => 'name', 'label' => 'Name', 'autocomplete' => 'name'])
        @include('auth._field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'username'])
        @include('auth._field', ['name' => 'password', 'label' => 'Password (8 characters or more)', 'type' => 'password', 'autocomplete' => 'new-password'])
        @include('auth._field', ['name' => 'password_confirmation', 'label' => 'Repeat password', 'type' => 'password', 'autocomplete' => 'new-password'])
        <button class="course-btn mt-2">Create Account</button>
        <p class="mt-5 text-sm text-slate-400">Already have an account? <a href="{{ route('login') }}" class="text-cyan-400">Sign in</a></p>
    </form>
@endsection
