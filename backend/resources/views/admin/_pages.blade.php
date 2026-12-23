@if ($paginator->hasPages())
    <nav class="flex items-center gap-3 text-sm">
        @if ($paginator->previousPageUrl())<a class="btn btn-ghost" href="{{ $paginator->previousPageUrl() }}">السابق</a>@endif
        <span class="text-slate-400">صفحة {{ $paginator->currentPage() }} من {{ $paginator->lastPage() }}</span>
        @if ($paginator->nextPageUrl())<a class="btn btn-ghost" href="{{ $paginator->nextPageUrl() }}">التالي</a>@endif
    </nav>
@endif
