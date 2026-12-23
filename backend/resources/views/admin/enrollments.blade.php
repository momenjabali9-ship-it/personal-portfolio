@extends('layouts.admin')
@section('title', 'الاشتراكات')

@section('content')
    <div class="grid gap-3">
        @forelse ($enrollments as $enrollment)
            <div class="admin-card !py-4 flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[14rem]">
                    <p class="font-bold">{{ $enrollment->user->name }} <span class="badge {{ $enrollment->isActive() ? 'badge-on' : 'badge-wait' }}">{{ $enrollment->isActive() ? 'مفعّل' : 'ينتظر الدفع' }}</span></p>
                    <p class="text-slate-400 text-sm"><a href="mailto:{{ $enrollment->user->email }}" class="text-cyan-400" dir="ltr">{{ $enrollment->user->email }}</a></p>
                    <p class="text-slate-400 text-sm">{{ $enrollment->course->title }} · @if ((float) $enrollment->amount > 0)<span dir="ltr">${{ $enrollment->amount }}</span>@else مجانية @endif @if ($enrollment->isActive()) · أنجز {{ $enrollment->progress() }}%@endif</p>
                </div>
                @unless ($enrollment->isActive())
                    <form method="post" action="{{ route('admin.enrollments.update', $enrollment) }}">@csrf @method('put')<button class="btn">فتح الدورة</button></form>
                @endunless
                <form method="post" action="{{ route('admin.enrollments.update', $enrollment) }}" onsubmit="return confirm('حذف الاشتراك وتقدم الطالب نهائيًا؟')">@csrf @method('delete')<button class="btn btn-danger">حذف</button></form>
            </div>
        @empty
            <p class="text-slate-400">لا توجد اشتراكات بعد.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $enrollments->links('admin._pages') }}</div>
@endsection
