@foreach (['success' => 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300', 'error' => 'border-red-500/40 bg-red-500/10 text-red-300'] as $key => $style)
    @if (session($key))
        <p role="status" class="mb-6 rounded-xl border px-4 py-3 text-sm {{ $style }}">{{ session($key) }}</p>
    @endif
@endforeach
