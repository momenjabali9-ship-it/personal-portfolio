@extends('layouts.admin')
@section('title', 'النبذة والروابط')

@section('content')
    <form method="post" action="{{ route('admin.settings') }}" class="admin-card grid sm:grid-cols-2 gap-5">
        @csrf @method('put')
        @foreach ($fields as $name => $field)
            @include('admin._input', ['value' => $values[$name]])
        @endforeach
        <div class="sm:col-span-2"><button class="btn">حفظ</button></div>
    </form>
@endsection
