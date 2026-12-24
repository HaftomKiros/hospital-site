
{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     HERO "” Style 3: Split-Panel Slider (Light bg + Photo)
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
@if($heroStyle === 'split')
@php
$splitSlides = [
    [
        'bg'        => '#EBF4FF',
        'accent'    => '#035829',
        'badge'     => $settings['hero_slide1_badge'] ?? 'Quality Care. Healthy Community.',
        'title'     => ls($settings,'hero_heading1','Your Health') . ' + ' . ls($settings,'hero_heading2','Our Commitment'),
        'subtitle'  => ls($settings,'hero_description'),
        'cta1_txt'  => ls($settings,'hero_btn_text','Book Appointment'),
        'cta1_url'  => route('appointment'),
        'cta1_icon' => 'fas fa-calendar-check',
        'cta2_txt'  => 'Find a Doctor',
        'cta2_url'  => route('doctors'),
        'cta2_icon' => 'fas fa-user-md',
        'image'     => $settings['hero_image'] ?? 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=900&q=80',
        'stat_num'  => $settings['about_stat2_num'] ?? '50+',
        'stat_lbl'  => $settings['about_stat2_lbl'] ?? 'Medical Specialists',
        'stat_icon' => 'fas fa-user-md',
    ],
    [
        'bg'        => '#F0F7FF',
        'accent'    => '#035829',
        'badge'     => $settings['hero_slide2_badge'] ?? 'Trusted for Our Expertise.',
        'title'     => 'Expert Doctors & Specialists',
        'subtitle'  => 'Our experienced team of physicians delivers world-class care with compassion and precision.',
        'cta1_txt'  => 'Meet Our Doctors',
        'cta1_url'  => route('doctors'),
        'cta1_icon' => 'fas fa-user-md',
        'cta2_txt'  => 'Book Appointment',
        'cta2_url'  => route('appointment'),
        'cta2_icon' => 'fas fa-calendar-check',
        'image'     => $settings['hero_image2'] ?? 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=900&q=80',
        'stat_num'  => $settings['about_stat1_num'] ?? '15+',
        'stat_lbl'  => $settings['about_stat1_lbl'] ?? 'Years of Service',
        'stat_icon' => 'fas fa-award',
    ],
    [
        'bg'        => '#EEF6FF',
        'accent'    => '#035829',
        'badge'     => $settings['hero_slide3_badge'] ?? 'Chosen for Our Care.',
        'title'     => 'Advanced Facilities & Modern Care',
        'subtitle'  => 'State-of-the-art equipment and a 24/7 emergency unit "” all under one roof for your complete care.',
        'cta1_txt'  => 'View Departments',
        'cta1_url'  => route('facilities'),
        'cta1_icon' => 'fas fa-building',
        'cta2_txt'  => 'Emergency: 24/7',
        'cta2_url'  => route('contact'),
        'cta2_icon' => 'fas fa-ambulance',
        'image'     => $settings['hero_image3'] ?? 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=900&q=80',
        'stat_num'  => $settings['about_stat3_num'] ?? '30K+',
        'stat_lbl'  => $settings['about_stat3_lbl'] ?? 'Patients Served',
        'stat_icon' => 'fas fa-heart',
    ],
];
@endphp

<div id="heroSplitSlider" class="relative overflow-hidden" style="min-height:520px;">

    @foreach($splitSlides as $si => $sl)
    <div class="split-slide transition-opacity duration-700 ease-in-out
                {{ $si === 0 ? 'opacity-100 relative' : 'opacity-0 absolute inset-0 pointer-events-none' }}"
         id="split-{{ $si }}"
         style="background-color:{{ $sl['bg'] }}; min-height:520px;">

        <div class="max-w-screen-xl mx-auto px-6 sm:px-10 grid lg:grid-cols-2 items-stretch min-h-[520px]">

            {{-- LEFT: Text Panel --}}
            <div class="flex flex-col justify-center py-8 lg:py-12 lg:pr-12 text-left space-y-5">
                <p class="text-sm font-black tracking-widest uppercase" style="color:{{ $sl['accent'] }}">
                    // {{ $sl['badge'] }}
                </p>
                <h1 class="text-2xl sm:text-3xl xl:text-4xl font-black text-gray-900 leading-tight">
                    {{ $sl['title'] }}
                </h1>
                <p class="text-gray-500 text-sm sm:text-base leading-relaxed max-w-md">
                    {{ $sl['subtitle'] }}
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ $sl['cta1_url'] }}"
                       class="inline-flex items-center gap-2 text-white font-bold text-sm px-6 py-3 rounded-xl shadow-md transition-all hover:-translate-y-0.5 hover:shadow-lg"
                       style="background-color:{{ $sl['accent'] }}">
                        <i class="{{ $sl['cta1_icon'] }}"></i> {{ $sl['cta1_txt'] }}
                    </a>
                    <a href="{{ $sl['cta2_url'] }}"
                       class="inline-flex items-center gap-2 bg-white font-bold text-sm px-6 py-3 rounded-xl shadow-sm border-2 transition-all hover:shadow-md"
                       style="color:{{ $sl['accent'] }}; border-color:{{ $sl['accent'] }}">
                        <i class="{{ $sl['cta2_icon'] }}"></i> {{ $sl['cta2_txt'] }}
                    </a>
                </div>
                <div class="inline-flex items-center gap-3 bg-white rounded-2xl px-4 py-3 shadow-sm border border-gray-100 w-fit">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background-color:{{ $sl['accent'] }}18">
                        <i class="{{ $sl['stat_icon'] }} text-sm" style="color:{{ $sl['accent'] }}"></i>
                    </div>
                    <div>
                        <div class="text-lg font-black text-gray-900 leading-tight">{{ $sl['stat_num'] }}</div>
                        <div class="text-xs text-gray-400 font-medium">{{ $sl['stat_lbl'] }}</div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Photo with diagonal clip --}}
            <div class="hidden lg:block relative overflow-hidden" style="min-height:520px;">
                <div class="absolute inset-0" style="clip-path: polygon(6% 0%, 100% 0%, 100% 100%, 0% 100%);">
                    <img src="{{ $sl['image'] }}" alt="{{ $sl['title'] }}" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0" style="background:linear-gradient(to right,{{ $sl['bg'] }}AA 0%,transparent 25%)"></div>
                </div>
                <div class="absolute bottom-5 right-5 bg-white/80 backdrop-blur rounded-full px-3 py-1 text-xs font-bold shadow-sm">
                    <span style="color:{{ $sl['accent'] }}">{{ $si+1 }}</span><span class="text-gray-400"> / {{ count($splitSlides) }}</span>
                </div>
            </div>

            {{-- Mobile: photo strip --}}
            <div class="lg:hidden w-full h-48 overflow-hidden rounded-2xl mb-8 mt-2">
                <img src="{{ $sl['image'] }}" alt="{{ $sl['title'] }}" class="w-full h-full object-cover">
            </div>

        </div>
    </div>
    @endforeach

    {{-- Prev / Next --}}
    <button onclick="splitSlide(-1)"
            class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-30 w-10 h-10 bg-white hover:bg-primary-600 hover:text-white text-gray-500 rounded-full shadow-md border border-gray-200 flex items-center justify-center transition-all">
        <i class="fas fa-chevron-left text-sm"></i>
    </button>
    <button onclick="splitSlide(1)"
            class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-30 w-10 h-10 bg-white hover:bg-primary-600 hover:text-white text-gray-500 rounded-full shadow-md border border-gray-200 flex items-center justify-center transition-all">
        <i class="fas fa-chevron-right text-sm"></i>
    </button>

    {{-- Dots --}}
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2">
        @foreach($splitSlides as $si => $sl)
        <button onclick="goSplit({{ $si }})" id="sdot-{{ $si }}"
                class="rounded-full transition-all duration-300 {{ $si===0 ? 'w-7 h-2.5 bg-primary-600' : 'w-2.5 h-2.5 bg-gray-300 hover:bg-primary-400' }}">
        </button>
        @endforeach
    </div>

</div>

{{-- Stats strip --}}
<div class="bg-white border-t border-gray-100 shadow-sm">
    <div class="max-w-screen-xl mx-auto px-6 sm:px-10">
        <div class="grid sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-100 py-5">
            @foreach([
                ['fas fa-clock',   'text-primary-600',  'bg-green-50',  '24/7 Emergency Care',    'Round-the-clock care for any medical emergency.'],
                ['fas fa-user-md', 'text-green-600', 'bg-green-50', 'Experienced Medical Team','Highly qualified doctors dedicated to your well-being.'],
                ['fas fa-heart',   'text-red-500',   'bg-red-50',   'Patient Focused Service', 'We care about you and your family at every step.'],
            ] as [$icon,$col,$bg,$title,$desc])
            <div class="flex items-center gap-4 py-4 sm:py-0 sm:px-8 first:sm:pl-0 last:sm:pr-0">
                <div class="w-11 h-11 {{ $bg }} rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="{{ $icon }} {{ $col }} text-lg"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm">{{ $title }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif


