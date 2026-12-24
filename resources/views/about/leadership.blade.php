@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Hospital Leadership' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="About Us"
    title="Hospital Leadership"
    subtitle="Meet the dedicated professionals who guide {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}"
/>

<section class="py-10 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-10">

        {{-- ── Director's Message ── --}}
        <div class="bg-gradient-to-br from-blue-50 to-white rounded-3xl p-8 sm:p-12 border border-blue-100">
            <div class="flex flex-col sm:flex-row gap-8 items-start">
                @if(!empty($settings['director_image']))
                <div class="w-28 h-28 rounded-2xl overflow-hidden shadow-lg flex-shrink-0">
                    <img src="{{ $settings['director_image'] }}"
                         alt="{{ $settings['director_name'] ?? 'Medical Director' }}"
                         class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-28 h-28 bg-primary-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg">
                    <i class="fas fa-user-tie text-white text-4xl"></i>
                </div>
                @endif
                <div>
                    <span class="inline-block bg-green-100 text-primary-700 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                        Director's Message
                    </span>
                    <h2 class="text-2xl font-extrabold text-gray-900 mb-1">
                        {{ $settings['director_name'] ?? 'Dr. Semere Tesfay' }}
                    </h2>
                    <p class="text-primary-600 font-medium mb-4">
                        {{ $settings['director_title'] ?? 'Medical Director & Founder' }}
                    </p>
                    @if(!empty($settings['director_message1']))
                    <p class="text-gray-600 leading-relaxed mb-3">"{{ $settings['director_message1'] }}"</p>
                    @endif
                    @if(!empty($settings['director_message2']))
                    <p class="text-gray-600 leading-relaxed">"{{ $settings['director_message2'] }}"</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Team Snapshot (max 4 — teaser only) ── --}}
        <div>
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Our Medical Team</h2>
                    <p class="text-gray-500 text-sm mt-1">Experienced physicians and specialists.</p>
                </div>
                <a href="{{ route('doctors') }}"
                   class="inline-flex items-center gap-2 bg-green-50 hover:bg-primary-600 hover:text-white
                          text-primary-600 text-sm font-bold px-4 py-2 rounded-xl transition">
                    View All Doctors <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($doctors->take(4) as $doctor)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden text-center group hover:shadow-md transition">
                    <div class="h-32 sm:h-40 overflow-hidden bg-gray-100">
                        <img src="{{ $doctor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&background=1a56db&color=fff&size=400' }}"
                             alt="{{ $doctor->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-3">
                        <h3 class="font-bold text-gray-900 text-xs sm:text-sm truncate">{{ $doctor->name }}</h3>
                        <p class="text-primary-600 text-xs font-medium mt-0.5 truncate">{{ $doctor->getLocalSpecialty() }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            @if($doctors->count() > 4)
            <p class="text-center text-sm text-gray-400 mt-4">
                +{{ $doctors->count() - 4 }} more doctors on the
                <a href="{{ route('doctors') }}" class="text-primary-600 hover:underline font-semibold">Doctors page</a>.
            </p>
            @endif
        </div>

        {{-- ── Departments Summary (count + icons only — teaser) ── --}}
        @php $allDepts = \App\Models\Department::active()->get(); @endphp
        <div>
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Our Departments</h2>
                    <p class="text-gray-500 text-sm mt-1">{{ $allDepts->count() }} specialised departments delivering expert care.</p>
                </div>
                <a href="{{ route('departments') }}"
                   class="inline-flex items-center gap-2 bg-green-50 hover:bg-primary-600 hover:text-white
                          text-primary-600 text-sm font-bold px-4 py-2 rounded-xl transition">
                    View All <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            {{-- Show only first 6 as compact chips --}}
            <div class="flex flex-wrap gap-3">
                @php
                    $chipColors = ['#035829','#16a34a','#7c3aed','#ea580c','#db2777','#0891b2','#d97706','#0d9488','#e11d48','#475569'];
                @endphp
                @foreach($allDepts->take(6) as $i => $dept)
                <a href="{{ route('departments') }}#{{ Str::slug($dept->title) }}"
                   class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-full
                          text-sm font-semibold text-gray-700 hover:border-blue-400 hover:text-primary-600
                          shadow-sm hover:shadow transition-all">
                    @if(str_starts_with($dept->icon ?? '', 'fa'))
                        <i class="{{ $dept->icon }}" style="color:{{ $chipColors[$i % count($chipColors)] }};font-size:13px;"></i>
                    @else
                        <span style="font-size:14px;">{{ $dept->icon ?? '🏥' }}</span>
                    @endif
                    {{ $dept->getLocalTitle() }}
                </a>
                @endforeach

                @if($allDepts->count() > 6)
                <a href="{{ route('departments') }}"
                   class="flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-full
                          text-sm font-bold hover:bg-primary-700 shadow-sm transition-all">
                    +{{ $allDepts->count() - 6 }} more
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
                @endif
            </div>
        </div>

    </div>
</section>

{{-- ── Join Our Team CTA ── --}}
<section class="py-10 bg-gradient-to-br from-blue-900 to-blue-700 text-white text-center px-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-extrabold mb-3">Join Our Team</h2>
        <p class="text-blue-200 text-sm mb-6">
            We are always looking for passionate healthcare professionals to join our family.
        </p>
        <a href="{{ route('about.careers') }}"
           class="bg-white text-primary-700 hover:bg-green-50 px-8 py-3.5 rounded-xl font-bold
                  inline-flex items-center gap-2 transition shadow-sm hover:shadow-md">
            <i class="fas fa-briefcase"></i> View Open Positions
        </a>
    </div>
</section>

@endsection
