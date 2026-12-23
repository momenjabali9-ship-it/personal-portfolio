<div class="grid gap-3">
    @forelse ($messages as $message)
        <a href="{{ route('admin.messages.show', $message) }}" class="admin-card !py-4 flex items-center gap-4 hover:border-cyan-400/40">
            <span class="flex-1 min-w-0">
                <span class="block truncate {{ $message->read_at ? 'text-slate-300' : 'font-bold' }}" dir="auto">{{ $message->subject }}</span>
                <span class="block truncate text-slate-400 text-sm">{{ $message->name }} · {{ $message->created_at->format('Y-m-d H:i') }}</span>
            </span>
            @unless ($message->read_at)<span class="badge badge-on">جديدة</span>@endunless
        </a>
    @empty
        <p class="text-slate-400">لا توجد رسائل بعد.</p>
    @endforelse
</div>
