@extends('layouts.admin')
@section('title', ($item->exists ? 'تعديل ' : 'إضافة ').$resource['single'])

@section('content')
    <form method="post" enctype="multipart/form-data" class="admin-card grid sm:grid-cols-2 gap-5"
        action="{{ $item->exists ? route('admin.content.update', [$type, $item->id]) : route('admin.content.store', $type) }}">
        @csrf
        @if ($item->exists) @method('put') @endif
        @foreach ($resource['fields'] as $name => $field)
            @include('admin._input', ['value' => $item->$name ?? (['is_published' => true, 'icon' => 'fa-solid fa-code', 'theme' => 'cyan', 'price' => 0, 'rating' => 5][$name] ?? null)])
        @endforeach
        <div class="sm:col-span-2 flex gap-3">
            <button class="btn">حفظ</button>
            <a href="{{ route('admin.content.index', $type) }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
@endsection
