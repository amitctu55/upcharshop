@extends('layouts.pharmacy')
@section('title', 'Gallery — ' . $tenant->name)

@section('content')
@php
    $isDark = strtolower($theme['bg_color']) === '#0f172a';
    $querySuffix = request()->only(['theme', 'primary', 'secondary', 'bg', 'surface', 'font', 'header_style']);
@endphp

<section class="py-12 px-4 sm:px-8 max-w-7xl mx-auto" x-data="{ lightbox: null }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold">Pharmacy Gallery</h1>
            <p class="text-sm opacity-75 mt-1">Storefront, organized racks, cold-chain storage, and our pharmacist team.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('pharmacy.gallery', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}"
               class="px-3.5 py-2 rounded-xl {{ $activeCategory === 'all' ? 'text-white' : 'bg-slate-200/70 text-slate-700' }}"
               @if($activeCategory === 'all') style="background: var(--rx-primary);" @endif>All</a>
            @foreach($categories as $key => $label)
                <a href="{{ route('pharmacy.gallery', array_merge(['tenant' => $tenant->slug, 'category' => $key], $querySuffix)) }}"
                   class="px-3.5 py-2 rounded-xl {{ $activeCategory === $key ? 'text-white' : 'bg-slate-200/70 text-slate-700' }}"
                   @if($activeCategory === $key) style="background: var(--rx-primary);" @endif>{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($items as $item)
            <div @click="lightbox = {{ json_encode(['title' => $item->title, 'caption' => $item->caption, 'src' => str_starts_with($item->image_path, 'http') ? $item->image_path : asset('storage/' . $item->image_path)]) }}"
                 class="cursor-pointer rx-surface rounded-2xl overflow-hidden border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} shadow-sm hover:shadow-lg transition">
                <img src="{{ str_starts_with($item->image_path, 'http') ? $item->image_path : asset('storage/' . $item->image_path) }}"
                     alt="{{ $item->title }}" class="w-full h-52 object-cover">
                <div class="p-4">
                    <span class="text-[10px] uppercase font-bold tracking-wider rx-primary-text">{{ $categories[$item->category] ?? $item->category }}</span>
                    <h3 class="font-bold text-sm mt-1">{{ $item->title }}</h3>
                    @if($item->caption)<p class="text-xs opacity-70 mt-1">{{ $item->caption }}</p>@endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 opacity-70 text-sm">No gallery photos in this category yet.</div>
        @endforelse
    </div>

    {{-- Lightbox --}}
    <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" @click.self="lightbox = null">
        <div class="bg-white text-slate-900 rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl">
            <img :src="lightbox?.src" class="w-full max-h-[70vh] object-cover">
            <div class="p-4 flex items-center justify-between">
                <div>
                    <div class="font-bold text-sm" x-text="lightbox?.title"></div>
                    <div class="text-xs text-slate-500" x-text="lightbox?.caption"></div>
                </div>
                <button @click="lightbox = null" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold">Close</button>
            </div>
        </div>
    </div>
</section>
@endsection
