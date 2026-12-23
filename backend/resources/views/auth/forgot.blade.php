@extends('layouts.site')
@section('title', 'Forgot Password')

@section('content')
    <form method="post" action="{{ route('password.email') }}" class="admin-card max-w-md mx-auto !p-6 sm:!p-8">
        @csrf
        <h1 class="text-2xl sm:text-3xl font-bold mb-6 font-display">Forgot Password</h1>
        <p class="text-slate-400 text-sm mb-5">Enter your email and I will send you a reset link.</p>
        @include('auth._field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'username'])
        <button class="course-btn mt-2">Send Link</button>

    </form>
@endsection
