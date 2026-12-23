@extends('layouts.site')
@section('title', 'New Password')

@section('content')
    <form method="post" action="{{ route('password.update') }}" class="admin-card max-w-md mx-auto !p-6 sm:!p-8">
        @csrf
        <h1 class="text-2xl sm:text-3xl font-bold mb-6 font-display">New Password</h1>
        <input type="hidden" name="token" value="{{ $token }}">
        @include('auth._field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $email, 'autocomplete' => 'username'])
        @include('auth._field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'autocomplete' => 'new-password'])
        @include('auth._field', ['name' => 'password_confirmation', 'label' => 'Repeat password', 'type' => 'password', 'autocomplete' => 'new-password'])
        <button class="course-btn mt-2">Save Password</button>

    </form>
@endsection
