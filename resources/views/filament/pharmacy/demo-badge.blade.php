@php
    $u = auth()->user();
    $isDemo = $u?->tenant?->is_demo ?? false;
@endphp
@if($isDemo)
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 border border-amber-300 text-amber-900 text-xs font-bold">
        <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
        <span>DEMO MODE &bull; {{ $u->tenant->name }}</span>
        <a href="/demo" class="underline text-amber-800 hover:text-amber-950 ml-1">Switch Role</a>
    </div>
@endif
