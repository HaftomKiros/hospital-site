@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', __('site.page_facilities') . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')
<x-page-banner
    label="Our Facilities"
    title="{{ __('site.page_facilities') }}"
    subtitle="{{ __('site.page_facilities_sub') }}"
/>

<section class="py-12 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-8">
            @foreach($facilities as $facility)
            <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100">
                @if($facility->image)
                <div class="h-40 sm:h-48 overflow-hidden">
                    <img src="{{ $facility->image }}" alt="{{ $facility->title }}" class="w-full h-full object-cover">
                </div>
                @endif
                <div class="p-5 sm:p-7">
                    <div class="text-3xl sm:text-4xl mb-3 sm:mb-4">{{ $facility->icon }}</div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 sm:mb-3">{{ $facility->getLocalTitle() }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $facility->getLocalDescription() }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 sm:py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 text-center">
            @foreach([['fas fa-bed','500+','Bed Capacity'],['fas fa-user-md','150+','Specialist Doctors'],['fas fa-flask','20+','Labs & Diagnostics'],['fas fa-ambulance','24/7','Emergency Care']] as [$icon,$num,$lbl])
            <div class="bg-green-50 rounded-2xl p-5 sm:p-8">
                <div class="w-12 h-12 bg-primary-600 rounded-xl flex items-center justify-center mx-auto mb-3"><i class="{{ $icon }} text-white text-xl"></i></div>
                <div class="text-2xl sm:text-2xl font-extrabold text-primary-600">{{ $num }}</div>
                <div class="text-gray-500 mt-1 text-sm sm:text-base">{{ $lbl }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection




