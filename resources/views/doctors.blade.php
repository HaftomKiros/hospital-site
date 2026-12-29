@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Doctors in Alamata Town, Tigray, Ethiopia' . $sep . 'Semere Primary Hospital Medical Team')
@section('meta_desc', 'Meet the medical team at Semere Primary Hospital in Alamata Town, Tigray, Ethiopia. Qualified doctors and healthcare professionals providing Internal Medicine, Pediatrics, Gynecology, Surgery and Emergency care.')
@section('meta_keywords', 'doctors Alamata, doctors Tigray, physician Alamata Ethiopia, specialist Tigray, medical team Alamata, doctor near me Tigray')

@section('content')
<x-page-banner
    label="Our Doctors"
    title="{{ __('site.page_doctors') }}"
    subtitle="{{ __('site.page_doctors_sub') }}"
/>

{{-- ═══ FILTER BAR ═══ --}}
<div class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 space-y-4">

        {{-- Search --}}
        <div class="relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            <input type="text" id="docSearch" placeholder="Search doctors..."
                   oninput="applyFilters()"
                   class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-2xl text-sm bg-gray-50
                          focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 transition">
        </div>

        {{-- Department filter --}}
        @if($departments->count() > 0)
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Department</p>
            <div class="flex flex-wrap gap-2" id="deptTabs">
                <button onclick="setFilter('dept','all')" id="dept-tab-all"
                        class="filter-tab dept-tab active-tab px-4 py-2 rounded-full text-sm font-semibold transition-all
                               border border-blue-600 bg-primary-600 text-white">
                    All
                </button>
                @foreach($departments as $dept)
                <button onclick="setFilter('dept',{{ $dept->id }})" id="dept-tab-{{ $dept->id }}"
                        class="filter-tab dept-tab px-4 py-2 rounded-full text-sm font-semibold transition-all
                               border border-gray-200 bg-white text-gray-600 hover:border-blue-400 hover:text-primary-600">
                    {{ $dept->getLocalTitle() }}
                </button>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Specialty filter --}}
        @if($specialties->count() > 1)
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Specialty</p>
            <div class="flex flex-wrap gap-2" id="specTabs">
                <button onclick="setFilter('spec','all')" id="spec-tab-all"
                        class="filter-tab spec-tab active-tab px-4 py-2 rounded-full text-sm font-semibold transition-all
                               border border-blue-600 bg-primary-600 text-white">
                    All
                </button>
                @foreach($specialties as $spec)
                <button onclick="setFilter('spec', {{ json_encode($spec) }})"
                        id="spec-tab-{{ Str::slug($spec) }}"
                        class="filter-tab spec-tab px-4 py-2 rounded-full text-sm font-semibold transition-all
                               border border-gray-200 bg-white text-gray-600 hover:border-blue-400 hover:text-primary-600">
                    {{ $spec }}
                </button>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

{{-- ═══ DOCTORS GRID ═══ --}}
<section class="py-10 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- No results --}}
        <div id="noResults" style="display:none;" class="text-center py-24">
            <i class="fas fa-user-md text-5xl text-gray-200 mb-4"></i>
            <p class="text-gray-400 font-semibold text-lg">No doctors match your search.</p>
            <button onclick="resetFilters()"
                    class="mt-4 text-primary-600 text-sm hover:underline">Clear all filters</button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6" id="doctorGrid">
            @foreach($doctors as $doctor)
            <div class="doctor-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm
                        hover:shadow-xl transition-all group flex flex-col"
                 data-dept="{{ $doctor->department_id ?? 'none' }}"
                 data-spec="{{ $doctor->specialty }}"
                 data-search="{{ strtolower($doctor->name . ' ' . $doctor->specialty . ' ' . ($doctor->department?->title ?? '')) }}">

                {{-- Photo --}}
                <div class="relative overflow-hidden h-44 sm:h-60">
                    <img src="{{ $doctor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&size=400&background=1d4ed8&color=fff' }}"
                         alt="{{ $doctor->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent"></div>

                    {{-- Availability badge --}}
                    @if($doctor->is_available)
                    <span class="absolute top-3 right-3 bg-green-500 text-white text-[10px] font-bold
                                 px-2.5 py-1 rounded-full flex items-center gap-1 shadow">
                        <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span> Available
                    </span>
                    @else
                    <span class="absolute top-3 right-3 bg-gray-500 text-white text-[10px] font-bold
                                 px-2.5 py-1 rounded-full shadow">Busy</span>
                    @endif

                    {{-- Department badge overlaid at bottom of photo --}}
                    @if($doctor->department)
                    <div class="absolute bottom-3 left-3">
                        <span class="bg-primary-600/90 text-white text-[10px] font-semibold
                                     px-2.5 py-1 rounded-lg backdrop-blur-sm">
                            {{ $doctor->department->getLocalTitle() }}
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="p-4 sm:p-5 flex-1 flex flex-col">
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base leading-tight">
                        {{ $doctor->name }}
                    </h3>
                    <p class="text-primary-600 font-medium text-xs sm:text-sm mt-0.5">
                        {{ $doctor->getLocalSpecialty() }}
                    </p>

                    @if($doctor->experience)
                    <div class="flex items-center gap-1.5 mt-2 text-xs text-gray-400">
                        <i class="fas fa-briefcase text-[10px]"></i>
                        {{ $doctor->experience }}
                    </div>
                    @endif

                    @if($doctor->bio)
                    <p class="hidden sm:block text-gray-500 text-xs mt-3 leading-relaxed line-clamp-2 flex-1">
                        {{ $doctor->getLocalBio() }}
                    </p>
                    @endif

                    <a href="{{ route('appointment') }}?doctor={{ $doctor->id }}"
                       class="mt-4 w-full bg-primary-600 hover:bg-primary-700 text-white py-2.5 rounded-xl
                              text-xs sm:text-sm font-bold text-center flex items-center justify-center gap-2
                              transition shadow-sm hover:shadow-md">
                        <i class="fas fa-calendar-check text-xs"></i> Book Appointment
                    </a>
                </div>
            </div>
            @endforeach
            {{-- Empty state --}}
            @if($doctors->isEmpty())
            <div class="col-span-2 md:col-span-3 xl:col-span-4 py-20">
                <div class="max-w-md mx-auto text-center">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <div class="absolute inset-0 bg-green-100 rounded-full animate-pulse"></div>
                        <div class="relative w-32 h-32 bg-gradient-to-br from-blue-50 to-blue-200 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-md text-blue-400 text-6xl"></i>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-plus text-white text-sm font-bold"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Our Doctors Are Coming Soon</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-8 max-w-sm mx-auto">
                        We are building a team of dedicated medical specialists. Our expert doctors will be listed here soon. Contact us to get connected with the right care.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('appointment') }}"
                           class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-bold text-sm inline-flex items-center justify-center gap-2 transition shadow-sm">
                            <i class="fas fa-calendar-check text-xs"></i> Book Appointment
                        </a>
                        <a href="{{ route('contact') }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-bold text-sm inline-flex items-center justify-center gap-2 transition">
                            <i class="fas fa-phone text-xs"></i> Contact Us
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
var activeDept = 'all';
var activeSpec = 'all';

function setFilter(type, value) {
    if (type === 'dept') {
        activeDept = value;
        // Update dept tab styles
        document.querySelectorAll('.dept-tab').forEach(function(btn) {
            btn.classList.remove('bg-primary-600','text-white','border-blue-600');
            btn.classList.add('bg-white','text-gray-600','border-gray-200');
        });
        var activeId = (value === 'all') ? 'dept-tab-all' : 'dept-tab-' + value;
        var activeBtn = document.getElementById(activeId);
        if (activeBtn) {
            activeBtn.classList.remove('bg-white','text-gray-600','border-gray-200');
            activeBtn.classList.add('bg-primary-600','text-white','border-blue-600');
        }
    } else {
        activeSpec = value;
        // Update spec tab styles
        document.querySelectorAll('.spec-tab').forEach(function(btn) {
            btn.classList.remove('bg-primary-600','text-white','border-blue-600');
            btn.classList.add('bg-white','text-gray-600','border-gray-200');
        });
        var specId = (value === 'all') ? 'spec-tab-all' : 'spec-tab-' + value.toLowerCase().replace(/[^a-z0-9]+/g,'-');
        var specBtn = document.getElementById(specId);
        if (specBtn) {
            specBtn.classList.remove('bg-white','text-gray-600','border-gray-200');
            specBtn.classList.add('bg-primary-600','text-white','border-blue-600');
        }
    }
    applyFilters();
}

function applyFilters() {
    var query = document.getElementById('docSearch').value.toLowerCase().trim();
    var cards = document.querySelectorAll('.doctor-card');
    var shown = 0;

    cards.forEach(function(card) {
        var dept   = card.getAttribute('data-dept');
        var spec   = card.getAttribute('data-spec');
        var search = card.getAttribute('data-search');

        var deptMatch = (activeDept === 'all') || (String(activeDept) === String(dept));
        var specMatch = (activeSpec === 'all') || (spec === activeSpec);
        var searchMatch = (query === '') || search.includes(query);

        if (deptMatch && specMatch && searchMatch) {
            card.style.display = '';
            shown++;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('noResults').style.display = shown === 0 ? 'block' : 'none';
}

function resetFilters() {
    document.getElementById('docSearch').value = '';
    setFilter('dept', 'all');
    setFilter('spec', 'all');
}
</script>
@endpush
