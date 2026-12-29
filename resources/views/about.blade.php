@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'About Semere Primary Hospital Alamata Town, Tigray, Ethiopia' . $sep . 'Our Story and Mission')
@section('meta_desc', 'Learn about Semere Primary Hospital in Alamata Town, Tigray, Ethiopia. Developed from Dr. Semere Specialty Clinic, we are committed to providing accessible, quality and compassionate healthcare to patients in Alamata and surrounding communities.')
@section('meta_keywords', 'about Semere Hospital Alamata, hospital history Alamata, Dr Semere hospital Tigray, private hospital Alamata, healthcare mission Tigray Ethiopia')

@section('content')

{{-- Page Banner --}}
<x-page-banner
    label="About Us"
    title="{{ __('site.page_about') }}"
    subtitle="{{ ($settings['site_name'] ?? 'Semere Primary Hospital') . ' - ' . ls($settings,'site_tagline') }}"
/>

{{-- About Content --}}
<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <div class="relative">
                <div class="rounded-3xl overflow-hidden shadow-2xl h-72 sm:h-96 lg:h-[500px]">
                    <img src="{{ $settings['about_image'] ?? 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&q=80' }}"
                         alt="About {{ $settings['site_name'] ?? '' }}" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-5 right-4 sm:-bottom-6 sm:-right-6 bg-primary-600 text-white rounded-2xl p-4 sm:p-6 text-center shadow-xl">
                    <div class="text-2xl font-extrabold">{{ $settings['about_stat1_num'] ?? '15+' }}</div>
                    <div class="text-xs sm:text-sm opacity-90">{{ ls($settings,'about_stat1_lbl','Years of Service') }}</div>
                </div>
            </div>

            <div class="space-y-5 mt-8 lg:mt-0">
                <span class="section-badge">
                    <i class="fas fa-info-circle text-xs"></i>
                    {{ ls($settings,'about_badge','About Us') }}
                </span>
                <h2 class="text-2xl font-extrabold text-gray-900 leading-tight">
                    {{ ls($settings,'about_heading','Dedicated to Your Health & Well-Being') }}
                </h2>
                <p class="text-gray-600 leading-relaxed sm:text-lg">{{ ls($settings,'about_description') }}</p>
                <p class="text-gray-600 leading-relaxed">{{ ls($settings,'about_mission') }}</p>

                <div class="grid grid-cols-3 gap-3 sm:gap-4 py-2">
                    @foreach([
                        [$settings['about_stat2_num'] ?? '50+',  ls($settings,'about_stat2_lbl','Medical Specialists')],
                        [$settings['about_stat3_num'] ?? '30K+', ls($settings,'about_stat3_lbl','Patients Served')],
                        [$settings['about_stat4_num'] ?? '15+',  ls($settings,'about_stat4_lbl','Departments')],
                    ] as [$num,$lbl])
                    <div class="text-center p-3 sm:p-4 bg-green-50 rounded-2xl">
                        <div class="text-2xl font-extrabold text-primary-600">{{ $num }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ $lbl }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Medical Team (teaser) --}}
@if($doctors->count())
<section class="py-10 sm:py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between mb-8">
            <div>
                <span class="section-badge">
                    <i class="fas fa-user-md text-xs"></i>
                    {{ ls($settings,'about_team_badge','Our Team') }}
                </span>
                <h2 class="text-2xl font-extrabold text-gray-900 mt-3">
                    {{ ls($settings,'about_team_heading','Meet Our Medical Team') }}
                </h2>
            </div>
            <a href="{{ route('doctors') }}"
               class="hidden sm:inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700
                      text-white text-sm font-bold px-4 py-2 rounded-xl transition flex-shrink-0">
                View All Doctors <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($doctors->take(4) as $doctor)
            <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 group">
                <div class="relative overflow-hidden h-40 sm:h-56">
                    <img src="{{ $doctor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&background=1a56db&color=fff&size=400' }}"
                         alt="{{ $doctor->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @if($doctor->is_available)
                    <span class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-green-500 text-white text-xs font-semibold px-2 py-0.5 sm:px-3 sm:py-1 rounded-full">
                        {{ __('site.available') }}
                    </span>
                    @endif
                </div>
                <div class="p-3 sm:p-5 text-center">
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base">{{ $doctor->name }}</h3>
                    <p class="text-primary-600 text-xs sm:text-sm font-medium">{{ $doctor->getLocalSpecialty() }}</p>
                    <p class="text-gray-400 text-xs mt-1 hidden sm:block">{{ $doctor->experience }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-6 sm:hidden">
            <a href="{{ route('doctors') }}"
               class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white
                      text-sm font-bold px-6 py-3 rounded-xl transition">
                View All Doctors <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- Core Values --}}
<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="section-badge">
                <i class="fas fa-star text-xs"></i>
                {{ __('site.core_values') }}
            </span>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-4">
                {{ ls($settings,'about_values_heading','Our Core Values') }}
            </h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach([1,2,3,4] as $i)
            @php
                $defaults = [
                    1 => ['fas fa-heart',     'text-red-500',    'Compassion', 'We treat every patient with empathy, dignity and respect.'],
                    2 => ['fas fa-medal',     'text-yellow-500', 'Excellence', 'We strive for the highest standards in medical care and service.'],
                    3 => ['fas fa-shield-alt','text-primary-600',   'Integrity',  'Transparency and ethical practice guide every decision we make.'],
                    4 => ['fas fa-lightbulb', 'text-green-500',  'Innovation', 'We embrace the latest research and technology for better outcomes.'],
                ];
                $icon  = $settings['value'.$i.'_icon']  ?? $defaults[$i][0];
                $color = $settings['value'.$i.'_color'] ?? $defaults[$i][1];
                $title = ls($settings, 'value'.$i.'_title', $defaults[$i][2]);
                $desc  = ls($settings, 'value'.$i.'_desc',  $defaults[$i][3]);
            @endphp
            <div class="bg-gray-50 rounded-2xl p-5 sm:p-7 text-center card-hover border border-gray-100">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="{{ $icon }} {{ $color }} text-xl sm:text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-1 sm:mb-2 text-sm sm:text-base">{{ $title }}</h3>
                <p class="text-gray-500 text-xs sm:text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Why Work With Us --}}
<section class="py-10 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <span class="inline-flex items-center gap-2 bg-green-100 text-primary-700 text-xs font-bold uppercase tracking-widest px-3 py-1.5 rounded-full mb-3">
                    <i class="fas fa-users text-xs"></i> Why Work With Us
                </span>
                <h2 class="text-2xl font-extrabold text-gray-900">{{ $settings['join_heading'] ?? 'Why Join ' . ($settings['site_name'] ?? 'Semere Primary Hospital') . '?' }}</h2>
                <p class="text-gray-500 text-sm mt-1">{{ $settings['join_subheading'] ?? 'Be part of a team dedicated to serving our community with professionalism and care.' }}</p>
            </div>
            <a href="{{ route('about.careers') }}"
               class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white
                      text-sm font-bold px-5 py-2.5 rounded-xl transition flex-shrink-0 self-start">
                View Open Positions <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        @php
            $joinDefaults = [
                1 => ['🤝', 'Serve Your Community',    'Make a direct impact on the health and wellbeing of patients in Alamata and surrounding areas.'],
                2 => ['📚', 'Grow Professionally',     'Access continuous medical training, mentorship and opportunities to develop your clinical skills.'],
                3 => ['👥', 'Collaborative Team',      'Work alongside committed colleagues in a respectful, supportive and team-oriented environment.'],
                4 => ['🏥', 'Stable Employment',       'Join a growing primary hospital with reliable employment and long-term career opportunities.'],
                5 => ['⚖️', 'Fair Working Conditions', 'Benefit from clear scheduling, fair workplace policies and a management that values staff wellbeing.'],
                6 => ['🏅', 'Your Work is Valued',     'Your contributions to patient care and hospital operations are recognized and appreciated.'],
            ];
        @endphp
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($joinDefaults as $i => [$defIcon, $defTitle, $defDesc])
            @php
                $jIcon  = $settings['join'.$i.'_icon']  ?? $defIcon;
                $jTitle = $settings['join'.$i.'_title'] ?? $defTitle;
                $jDesc  = $settings['join'.$i.'_desc']  ?? $defDesc;
                $bgColors = ['bg-green-50','bg-blue-50','bg-purple-50','bg-amber-50','bg-cyan-50','bg-red-50'];
                $bg = $bgColors[$i-1];
            @endphp
            <div class="{{ $bg }} rounded-2xl p-5 border border-gray-100 hover:shadow-md transition">
                <div class="w-11 h-11 bg-white rounded-xl shadow-sm flex items-center justify-center mb-4 text-2xl">
                    {{ $jIcon }}
                </div>
                <h3 class="font-bold text-gray-900 mb-1 text-sm sm:text-base">{{ $jTitle }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $jDesc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
