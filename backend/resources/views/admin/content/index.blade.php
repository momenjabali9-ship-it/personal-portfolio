@extends('layouts.admin')
@section('title', $resource['title'])
@section('action')<a href="{{ route('admin.content.create', $type) }}" class="btn"><i class="fa-solid fa-plus"></i> إضافة {{ $resource['single'] }}</a>@endsection

@section('content')
    <div class="grid gap-3">
        @forelse ($items as $item)
            <div class="admin-card !py-4 flex flex-wrap items-center gap-4">
                <i class="{{ $item->icon ?? $resource['icon'] }} w-6 text-center text-cyan-400"></i>
                <div class="flex-1 min-w-[10rem]">
                    <a href="{{ route('admin.content.edit', [$type, $item->id]) }}" class="font-semibold hover:text-cyan-400"><bdi>{{ $item->{$resource['name']} }}</bdi></a>
                    @if ($type === 'lessons')<p class="text-slate-400 text-sm">{{ $item->course->title }}@if (blank($item->body) && blank($item->video_url)) · <span class="text-amber-300">بدون محتوى</span>@endif</p>@endif
                </div>
                @isset($item->is_published)<span class="badge {{ $item->is_published ? 'badge-on' : '' }}">{{ $item->is_published ? 'ظاهر' : 'مخفي' }}</span>@endisset
                <a href="{{ route('admin.content.edit', [$type, $item->id]) }}" class="btn btn-ghost">تعديل</a>
                <form method="post" action="{{ route('admin.content.destroy', [$type, $item->id]) }}" onsubmit="return confirm('حذف هذا العنصر نهائيًا؟')">@csrf @method('delete')<button class="btn btn-danger" aria-label="حذف"><i class="fa-solid fa-trash"></i></button></form>
            </div>
        @empty
            <p class="text-slate-400">لا يوجد شيء هنا بعد.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $items->links('admin._pages') }}</div>
@endsection
