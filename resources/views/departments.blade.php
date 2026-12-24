@extends('layouts.app')
@php
    $sep = $settings['site_title_separator'] ?? ' - ';

    // Soft accent palette — cycles through departments
    $accents = [
        ['bg'=>'#f0fdf4','border'=>'#bbf7d0','icon_bg'=>'#035829','text'=>'#035829'],  // blue
        ['bg'=>'#f0fdf4','border'=>'#bbf7d0','icon_bg'=>'#16a34a','text'=>'#15803d'],  // green
        ['bg'=>'#faf5ff','border'=>'#e9d5ff','icon_bg'=>'#7c3aed','text'=>'#6d28d9'],  // purple
        ['bg'=>'#fff7ed','border'=>'#fed7aa','icon_bg'=>'#ea580c','text'=>'#c2410c'],  // orange
        ['bg'=>'#fdf2f8','border'=>'#fbcfe8','icon_bg'=>'#db2777','text'=>'#be185d'],  // pink
        ['bg'=>'#ecfeff','border'=>'#a5f3fc','icon_bg'=>'#0891b2','text'=>'#0e7490'],  // cyan
        ['bg'=>'#fefce8','border'=>'#fde68a','icon_bg'=>'#d97706','text'=>'#b45309'],  // amber
        ['bg'=>'#f0fdfa','border'=>'#99f6e4','icon_bg'=>'#0d9488','text'=>'#0f766e'],  // teal
        ['bg'=>'#fff1f2','border'=>'#fecdd3','icon_bg'=>'#e11d48','text'=>'#be123c'],  // rose
        ['bg'=>'#f8fafc','border'=>'#cbd5e1','icon_bg'=>'#475569','text'=>'#334155'],  // slate
    ];
@endphp

@section('title', 'Departments' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="Medical Departments"
    title="Our Departments"
    subtitle="Specialised medical departments delivering expert care across a wide range of health conditions"
/>

{{-- ═══ DEPARTMENT CARDS ═══ --}}
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($departments as $i => $dept)
            @php $a = $accents[$i % count($accents)]; @endphp

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg
                        transition-all duration-300 group flex flex-col overflow-hidden"
                 id="{{ Str::slug($dept->title) }}">

                {{-- Top colour strip --}}
                <div style="height:4px; background:{{ $a['icon_bg'] }};
                            width:0; transition:width .4s ease;"
                     class="group-hover:w-full dept-strip"></div>

                <div class="p-6 flex-1 flex flex-col">

                    {{-- Icon + Title row --}}
                    <div class="flex items-start gap-4 mb-4">
                        {{-- Icon circle --}}
                        <div style="width:56px;height:56px;border-radius:16px;
                                    background:{{ $a['bg'] }};border:1.5px solid {{ $a['border'] }};
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                    transition:background .3s;">
                            @if(str_starts_with($dept->icon ?? '', 'fa'))
                                <i class="{{ $dept->icon }}"
                                   style="font-size:22px;color:{{ $a['icon_bg'] }};"></i>
                            @else
                                <span style="font-size:26px;line-height:1;">{{ $dept->icon ?? '🏥' }}</span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 text-base sm:text-lg leading-tight">
                                {{ $dept->getLocalTitle() }}
                            </h3>
                            @if($dept->head_doctor)
                            <p class="text-xs mt-1 flex items-center gap-1"
                               style="color:{{ $a['text'] }};">
                                <i class="fas fa-user-md" style="font-size:9px;"></i>
                                {{ $dept->head_doctor }}
                            </p>
                            @endif
                        </div>
                    </div>

                    {{-- Description --}}
                    <p class="text-gray-500 text-sm leading-relaxed mb-4 flex-1">
                        {{ $dept->getLocalDescription() }}
                    </p>

                    {{-- Services pills --}}
                    @if($dept->services_offered)
                    <div class="mb-5">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">
                            Services include
                        </p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(array_slice(explode(',', $dept->services_offered), 0, 5) as $svc)
                            <span style="background:{{ $a['bg'] }};color:{{ $a['text'] }};
                                         border:1px solid {{ $a['border'] }};
                                         font-size:.7rem;font-weight:600;
                                         padding:4px 10px;border-radius:50px;">
                                {{ trim($svc) }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Book button --}}
                    <a href="{{ route('appointment') }}?department={{ urlencode($dept->getLocalTitle()) }}"
                       class="mt-auto flex items-center justify-center gap-2 w-full py-3 rounded-xl
                              bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm
                              shadow-sm hover:shadow-md transition-all"
                       style="text-decoration:none;">
                        <i class="fas fa-calendar-check text-xs"></i>
                        Book Appointment
                    </a>

                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ═══ CALLOUT STRIP ═══ --}}
<section class="py-10 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="grid md:grid-cols-2 gap-5">

            <div class="rounded-2xl p-7 border border-green-100 bg-green-50 flex flex-col">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 bg-primary-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-md text-white"></i>
                    </div>
                    <h3 class="font-extrabold text-gray-900 text-base">Meet Our Doctors</h3>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-5 flex-1">
                    Our departments are led by specialist doctors who provide expert diagnosis, treatment and ongoing care.
                </p>
                <a href="{{ route('doctors') }}"
                   class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-xl text-sm
                          font-bold inline-flex items-center gap-2 transition self-start">
                    <i class="fas fa-arrow-right text-xs"></i> View Doctors
                </a>
            </div>

            <div class="rounded-2xl p-7 border border-green-100 bg-green-50 flex flex-col">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 bg-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hospital text-white"></i>
                    </div>
                    <h3 class="font-extrabold text-gray-900 text-base">Facilities &amp; Infrastructure</h3>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-5 flex-1">
                    Modern theatres, labs, radiology, 24/7 emergency, pharmacy and maternity wards — all under one roof.
                </p>
                <a href="{{ route('facilities') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm
                          font-bold inline-flex items-center gap-2 transition self-start">
                    <i class="fas fa-arrow-right text-xs"></i> View Facilities
                </a>
            </div>

        </div>
    </div>
</section>

{{-- ═══ CTA ═══ --}}
<section class="py-12 bg-gradient-to-br from-green-900 to-primary-600 text-white text-center px-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-extrabold mb-3">Not Sure Which Department You Need?</h2>
        <p class="text-green-200 text-sm mb-6">
            Book a General Medicine consultation and our doctors will direct you to the right specialist.
        </p>
        <a href="{{ route('appointment') }}"
           class="bg-white text-primary-700 hover:bg-green-50 px-8 py-3.5 rounded-xl
                  font-bold inline-flex items-center gap-2 transition shadow-sm hover:shadow-md">
            <i class="fas fa-calendar-check"></i> Book a Consultation
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Animate the top colour strip on hover via JS (Tailwind can't do dynamic width on hover with inline styles)
document.querySelectorAll('.dept-strip').forEach(function(strip) {
    var card = strip.closest('.group');
    card.addEventListener('mouseenter', function() { strip.style.width = '100%'; });
    card.addEventListener('mouseleave', function() { strip.style.width = '0';    });
});
</script>
@endpush
