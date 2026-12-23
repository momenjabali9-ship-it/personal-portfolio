@extends('layouts.admin')
@section('title', 'الرئيسية')

@section('content')
    @if ($paidWithoutStripe)
        <p class="mb-6 rounded-xl border border-amber-500/40 bg-amber-500/10 text-amber-200 px-4 py-3 text-sm">عندك دورات مدفوعة ومفاتيح Stripe غير مضافة. تصلك طلبات الطلاب في صفحة الاشتراكات، وتفتح الدورة لكل طالب بعد أن تستلم المبلغ.</p>
    @endif

    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        @foreach ($stats as [$label, $count, $link, $icon])
            <a href="{{ $link }}" class="admin-card hover:border-cyan-400/40">
                <i class="{{ $icon }} text-cyan-400"></i>
                <p class="text-3xl font-black my-2">{{ $count }}</p>
                <p class="text-slate-400 text-sm">{{ $label }}</p>
            </a>
        @endforeach
    </div>

    <h2 class="font-bold mb-3">آخر الرسائل</h2>
    @include('admin._messages')
@endsection
