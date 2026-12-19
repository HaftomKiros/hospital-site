@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Hospital Leadership' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="About Us"
    title="Hospital Leadership"
    subtitle="Meet the dedicated professionals who guide {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}"
>
</x-page-banner>

<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        {{-- Director's Message --}}
        <div class="bg-gradient-to-br from-blue-50 to-white rounded-3xl p-8 sm:p-12 border border-blue-100 mb-8">
            <div class="flex flex-col sm:flex-row gap-8 items-start">

                {{-- Photo or avatar --}}
                @if(!empty($settings['director_image']))
                <div class="w-28 h-28 rounded-2xl overflow-hidden shadow-lg flex-shrink-0">
                    <img src="{{ $settings['director_image'] }}" alt="{{ $settings['director_name'] ?? 'Medical Director' }}"
                         class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-28 h-28 bg-blue-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg">
                    <i class="fas fa-user-tie text-white text-4xl"></i>
                </div>
                @endif

                <div>
                    <span class="inline-block bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                        Director's Message
                    </span>
                    <h2 class="text-2xl font-extrabold text-gray-900 mb-1">
                        {{ $settings['director_name'] ?? 'Dr. Semere Tesfay' }}
                    </h2>
                    <p class="text-blue-600 font-medium mb-4">
                        {{ $settings['director_title'] ?? 'Medical Director & Founder' }}
                    </p>
                    @if(!empty($settings['director_message1']))
                    <p class="text-gray-600 leading-relaxed mb-4">"{{ $settings['director_message1'] }}"</p>
                    @endif
                    @if(!empty($settings['director_message2']))
                    <p class="text-gray-600 leading-relaxed">"{{ $settings['director_message2'] }}"</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Medical Team --}}
        <div class="text-center mb-10">
            <span class="section-badge"><i class="fas fa-user-md text-xs"></i> Our Team</span>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-4">
                {{ ls($settings,'about_team_heading','Meet Our Medical Team') }}
            </h2>
            <p class="text-gray-500 mt-2 max-w-xl mx-auto">
                Our experienced physicians and specialists are the heart of everything we do.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 mb-8">
            @foreach($doctors as $doctor)
            <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100">
                <div class="h-40 sm:h-52 bg-gray-100 overflow-hidden">
                    <img src="{{ $doctor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&background=1a56db&color=fff&size=400' }}"
                         alt="{{ $doctor->name }}" class="w-full h-full object-cover">
                </div>
                <div class="p-4 text-center">
                    <h3 class="font-bold text-gray-900 text-sm">{{ $doctor->name }}</h3>
                    <p class="text-blue-600 text-xs font-medium mt-0.5">{{ $doctor->getLocalSpecialty() }}</p>
                    <p class="text-gray-400 text-xs mt-1">{{ $doctor->experience }}</p>
                    <a href="{{ route('appointment') }}"
                       class="mt-3 w-full bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 py-1.5 rounded-lg text-xs font-semibold text-center block transition">
                        Book Appointment
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Departments grid (from database) --}}
        <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100">
            <h3 class="text-xl font-extrabold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-sitemap text-blue-500"></i> Hospital Departments
            </h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach(\App\Models\Department::active()->get() as $dept)
                <a href="{{ route('departments') }}#{{ Str::slug($dept->title) }}"
                   class="flex items-start gap-3 p-4 bg-white rounded-xl hover:shadow-md transition border border-gray-100">
                    <div class="text-2xl flex-shrink-0">{{ $dept->icon }}</div>
                    <div>
                        <div class="font-semibold text-gray-800 text-sm">{{ $dept->getLocalTitle() }}</div>
                        <div class="text-gray-500 text-xs mt-0.5">{{ Str::limit($dept->getLocalDescription(), 55) }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

    </div>
</section>

<section class="py-8 bg-gradient-to-br from-blue-900 to-blue-700 text-white text-center px-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl sm:text-2xl font-extrabold mb-3">Join Our Team</h2>
        <p class="text-blue-100 mb-6">We are always looking for passionate healthcare professionals to join our family.</p>
        <a href="{{ route('about.careers') }}"
           class="bg-white text-blue-700 hover:bg-blue-50 px-8 py-3.5 rounded-xl font-bold inline-flex items-center gap-2 transition">
            <i class="fas fa-briefcase"></i> View Open Positions
        </a>
    </div>
</section>

@endsection





