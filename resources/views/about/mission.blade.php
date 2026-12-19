@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Mission & Vision' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="About Us"
    title="Mission &amp; Vision"
    subtitle="Our guiding purpose and the future we are building together"
>
</x-page-banner>

<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="grid md:grid-cols-2 gap-10">

            {{-- Mission --}}
            <div class="bg-blue-600 rounded-3xl p-8 sm:p-10 text-white">
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-bullseye text-2xl"></i>
                </div>
                <h2 class="text-2xl sm:text-2xl font-extrabold mb-5">Our Mission</h2>
                <p class="text-blue-100 leading-relaxed text-base sm:text-lg">
                    {{ ls($settings,'mission_statement') }}
                </p>
                <ul class="mt-6 space-y-3 text-blue-100 text-sm">
                    @foreach(array_filter(explode('|', $settings['mission_points'] ?? '')) as $point)
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-white mt-0.5 flex-shrink-0"></i>
                        <span>{{ trim($point) }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Vision --}}
            <div class="bg-gray-50 rounded-3xl p-8 sm:p-10 border border-gray-100">
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-eye text-blue-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 mb-5">Our Vision</h2>
                <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
                    {{ ls($settings,'vision_statement') }}
                </p>
                <ul class="mt-6 space-y-3 text-gray-600 text-sm">
                    @foreach(array_filter(explode('|', $settings['vision_points'] ?? '')) as $point)
                    <li class="flex items-start gap-3">
                        <i class="fas fa-star text-blue-500 mt-0.5 flex-shrink-0"></i>
                        <span>{{ trim($point) }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Core Values (from admin About settings) --}}
        <div class="mt-16">
            <div class="text-center mb-10">
                <span class="section-badge"><i class="fas fa-star text-xs"></i> What We Stand For</span>
                <h2 class="text-2xl font-extrabold text-gray-900 mt-4">
                    {{ ls($settings,'about_values_heading','Our Core Values') }}
                </h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach([1,2,3,4] as $i)
                @php
                    $defaults = [1=>['fas fa-heart','text-red-500','bg-red-50','Compassion','Every patient is treated with empathy, dignity and respect.'],2=>['fas fa-medal','text-amber-500','bg-amber-50','Excellence','We strive for the highest clinical and service standards.'],3=>['fas fa-shield-alt','text-blue-500','bg-blue-50','Integrity','Transparency and ethics guide every decision we make.'],4=>['fas fa-lightbulb','text-green-500','bg-green-50','Innovation','We embrace evidence-based practice and new technologies.']];
                    $icon  = $settings['value'.$i.'_icon']  ?? $defaults[$i][0];
                    $col   = $settings['value'.$i.'_color'] ?? $defaults[$i][1];
                    $bg    = $defaults[$i][2];
                    $title = ls($settings,'value'.$i.'_title',$defaults[$i][3]);
                    $desc  = ls($settings,'value'.$i.'_desc', $defaults[$i][4]);
                @endphp
                <div class="{{ $bg }} rounded-2xl p-6 text-center card-hover border border-gray-100">
                    <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center mx-auto mb-3">
                        <i class="{{ $icon }} {{ $col }} text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base mb-1">{{ $title }}</h3>
                    <p class="text-gray-500 text-xs leading-relaxed hidden sm:block">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="py-8 bg-gradient-to-br from-blue-900 to-blue-700 text-white text-center px-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl sm:text-2xl font-extrabold mb-3">Ready to Experience Our Care?</h2>
        <p class="text-blue-100 mb-6">Book an appointment with our experienced medical team today.</p>
        <a href="{{ route('appointment') }}" class="btn-primary text-white px-8 py-3.5 rounded-xl font-bold inline-flex items-center gap-2">
            <i class="fas fa-calendar-check"></i> Book Appointment
        </a>
    </div>
</section>

@endsection





