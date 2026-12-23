@extends('layouts.admin')
@section('title', 'رسالة')

@section('content')
    <div class="admin-card">
        <h2 class="text-xl font-bold mb-2" dir="auto">{{ $message->subject }}</h2>
        <p class="text-slate-400 text-sm mb-6">{{ $message->name }} · <a href="mailto:{{ $message->email }}" class="text-cyan-400" dir="ltr">{{ $message->email }}</a> · {{ $message->created_at->format('Y-m-d H:i') }}</p>
        <p class="whitespace-pre-wrap leading-8 break-words" dir="auto">{{ $message->message }}</p>
    </div>
    <div class="flex gap-3 mt-5">
        <a class="btn" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}">رد بالبريد</a>
        <form method="post" action="{{ route('admin.messages.show', $message) }}" onsubmit="return confirm('حذف هذه الرسالة نهائيًا؟')">@csrf @method('delete')<button class="btn btn-danger">حذف</button></form>
    </div>
@endsection
