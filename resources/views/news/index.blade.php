@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp
@extends('layouts.app')
@section('title', 'News & Events' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

{{-- Banner --}}
<x-page-banner
    label="Stay Informed"
    title="News & Events"
    subtitle="Latest news, upcoming events and health tips from {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}"
>
</x-page-banner>

<section class="py-10 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Category Filter Tabs --}}
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('news') }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition
                      {{ !isset($activeCategory) ? 'bg-primary-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-green-50 border border-slate-200' }}">
                All
            </a>
            @foreach($categories as $catKey => $catLabel)
            <a href="{{ route('news.category', $catKey) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition
                      {{ (isset($activeCategory) && $activeCategory === $catKey) ? 'bg-primary-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-green-50 border border-slate-200' }}">
                {{ $catLabel }}
            </a>
            @endforeach
        </div>

        {{-- Articles Grid --}}
        @if($articles->count())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
            <a href="{{ route('news.show', $article->slug) }}"
               class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 group flex flex-col">

                {{-- Image --}}
                <div class="relative h-48 overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                    @if($article->image)
                    <img src="{{ $article->image }}" alt="{{ $article->getLocalTitle() }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-newspaper text-blue-300 text-5xl"></i>
                    </div>
                    @endif

                    {{-- Category badge --}}
                    <span class="absolute top-3 left-3 {{ $article->category_color }} text-xs font-bold px-3 py-1 rounded-full">
                        {{ $article->category_label }}
                    </span>

                    {{-- Event date badge --}}
                    @if($article->event_date)
                    <div class="absolute top-3 right-3 bg-white rounded-xl px-3 py-1.5 text-center shadow-sm">
                        <div class="text-primary-600 font-black text-sm leading-tight">{{ $article->event_date->format('d') }}</div>
                        <div class="text-slate-500 text-[10px] font-semibold uppercase">{{ $article->event_date->format('M') }}</div>
                    </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                        <i class="fas fa-user text-[10px]"></i>
                        <span>{{ $article->author ?? 'Semere Primary Hospital' }}</span>
                        <span>·</span>
                        <span>{{ $article->published_at ? $article->published_at->format('M d, Y') : '' }}</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base mb-2 group-hover:text-primary-600 transition-colors line-clamp-2">
                        {{ $article->getLocalTitle() }}
                    </h3>
                    <p class="text-gray-500 text-xs sm:text-sm leading-relaxed line-clamp-3 flex-1">
                        {{ $article->getLocalExcerpt() }}
                    </p>

                    @if($article->event_location)
                    <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-3">
                        <i class="fas fa-map-marker-alt text-primary-400 text-[10px]"></i>
                        <span>{{ $article->event_location }}</span>
                    </div>
                    @endif

                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs text-primary-600 font-semibold flex items-center gap-1">
                            Read more <i class="fas fa-arrow-right text-[10px]"></i>
                        </span>
                        <span class="text-xs text-slate-400 flex items-center gap-1">
                            <i class="fas fa-eye text-[10px]"></i> {{ $article->views }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($articles->hasPages())
        <div class="mt-8">{{ $articles->links() }}</div>
        @endif

        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
            <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-newspaper text-blue-300 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-700 mb-2">No articles found</h3>
            <p class="text-gray-400 text-sm">Check back soon for the latest news and events.</p>
        </div>
        @endif

    </div>
</section>

@endsection
