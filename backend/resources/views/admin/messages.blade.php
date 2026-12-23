@extends('layouts.admin')
@section('title', 'الرسائل')

@section('content')
    @include('admin._messages')
    <div class="mt-6">{{ $messages->links('admin._pages') }}</div>
@endsection
