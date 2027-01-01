<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" style="margin:0;padding:0;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- ── Primary SEO ── --}}
    <title>@yield('title', ($settings['site_name'] ?? 'Semere Primary Hospital') . ' - ' . ($settings['site_tagline'] ?? 'Quality Healthcare in Alamata Town, Tigray, Ethiopia'))</title>
    <meta name="description" content="@yield('meta_desc', 'Semere Primary Hospital in Alamata Town, Tigray, Ethiopia. Providing quality healthcare including Internal Medicine, Pediatrics, Gynecology, Emergency Care, Surgery, Laboratory and Radiology services. Book an appointment today.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Semere Primary Hospital, hospital in Alamata, hospital in Tigray, primary hospital Ethiopia, Alamata hospital, Tigray hospital, healthcare Alamata, doctor Alamata, emergency hospital Tigray, medical services Alamata, hospital near me Tigray')">
    <meta name="author" content="{{ $settings['site_name'] ?? 'Semere Primary Hospital' }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- ── Open Graph (Facebook, WhatsApp, Telegram) ── --}}
    <meta property="og:type"        content="@yield('og_type', 'website')">
    <meta property="og:site_name"   content="{{ $settings['site_name'] ?? 'Semere Primary Hospital' }}">
    <meta property="og:title"       content="@yield('og_title', ($settings['site_name'] ?? 'Semere Primary Hospital') . ' - Quality Healthcare in Alamata Town, Tigray, Ethiopia')">
    <meta property="og:description" content="@yield('og_desc', 'Semere Primary Hospital in Alamata Town, Tigray, Ethiopia — quality healthcare, compassionate service. Internal Medicine, Pediatrics, Emergency Care, Surgery, Laboratory and more.')">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:image"       content="@yield('og_image', !empty($settings['hero_slide1_image']) ? $settings['hero_slide1_image'] : (!empty($settings['site_logo']) ? $settings['site_logo'] : asset('images/semere_logo.png')))">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt"    content="{{ $settings['site_name'] ?? 'Semere Primary Hospital' }} - Alamata Town, Tigray, Ethiopia">>
    <meta property="og:locale"      content="en_ET">

    {{-- ── Twitter / X Card ── --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('og_title', ($settings['site_name'] ?? 'Semere Primary Hospital') . ' - Quality Healthcare in Alamata Town, Tigray, Ethiopia')">
    <meta name="twitter:description" content="@yield('og_desc', 'Semere Primary Hospital in Alamata Town, Tigray, Ethiopia — quality healthcare, compassionate service.')">
    <meta name="twitter:image"       content="@yield('og_image', !empty($settings['site_logo']) ? $settings['site_logo'] : asset('images/semere_logo.png'))">

    {{-- ── Geo Tags (helps local search) ── --}}
    <meta name="geo.region"      content="ET-TI">
    <meta name="geo.placename"   content="Alamata Town, Tigray, Ethiopia">
    <meta name="geo.position"    content="{{ $settings['site_lat'] ?? '12.7922' }};{{ $settings['site_lng'] ?? '39.5581' }}">
    <meta name="ICBM"            content="{{ $settings['site_lat'] ?? '12.7922' }}, {{ $settings['site_lng'] ?? '39.5581' }}">

    {{-- ── Schema.org JSON-LD (most important for Google) ── --}}
    @php
        $schemaData = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Hospital',
            'name'        => $settings['site_name'] ?? 'Semere Primary Hospital',
            'alternateName' => ['Semere Hospital', 'Semere Primary Hospital Alamata'],
            'description' => ($settings['site_tagline'] ?? 'Quality Healthcare and Compassionate Service') . ' — located in Alamata Town, Tigray, Ethiopia.',
            'url'         => config('app.url'),
            'logo'        => url(!empty($settings['site_logo']) ? $settings['site_logo'] : asset('images/semere_logo.png')),
            'image'       => url(!empty($settings['hero_slide1_image']) ? $settings['hero_slide1_image'] : (!empty($settings['site_logo']) ? $settings['site_logo'] : asset('images/semere_logo.png'))),
            'telephone'   => $settings['site_phone'] ?? '',
            'email'       => $settings['site_email'] ?? '',
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $settings['site_address'] ?? 'Alamata',
                'addressLocality' => 'Alamata',
                'addressRegion'   => 'Tigray',
                'addressCountry'  => 'ET',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => $settings['site_lat'] ?? '12.7922',
                'longitude' => $settings['site_lng'] ?? '39.5581',
            ],
            'openingHoursSpecification' => [
                ['@type'=>'OpeningHoursSpecification','dayOfWeek'=>['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],'opens'=>'08:00','closes'=>'20:00'],
                ['@type'=>'OpeningHoursSpecification','dayOfWeek'=>['Sunday'],'opens'=>'00:00','closes'=>'23:59','description'=>'Emergency services available 24/7'],
            ],
            'medicalSpecialty' => ['Internal Medicine','Pediatrics','Gynecology','Emergency Medicine','General Surgery','Radiology','Laboratory Medicine','Community Health'],
            'availableService' => [
                ['@type'=>'MedicalTherapy','name'=>'Internal Medicine Consultation'],
                ['@type'=>'MedicalTherapy','name'=>'Pediatric Care'],
                ['@type'=>'MedicalTherapy','name'=>'Gynecology and Obstetrics'],
                ['@type'=>'MedicalTherapy','name'=>'Emergency and Critical Care'],
                ['@type'=>'MedicalTherapy','name'=>'General Surgical Services'],
                ['@type'=>'DiagnosticLab', 'name'=>'Laboratory Services'],
                ['@type'=>'MedicalImagingTechnique','name'=>'Digital X-Ray and Doppler Ultrasound'],
                ['@type'=>'MedicalTherapy','name'=>'ECG (Electrocardiogram)'],
            ],
            'sameAs'     => array_values(array_filter([
                $settings['site_facebook']  ?? null,
                $settings['site_instagram'] ?? null,
                $settings['site_twitter']   ?? null,
                $settings['site_maps_url']  ?? 'https://maps.app.goo.gl/TFNVRMqUyubFV62c7',
            ])),
            'hasMap'             => $settings['site_maps_url'] ?? 'https://maps.app.goo.gl/TFNVRMqUyubFV62c7',
            'currenciesAccepted' => 'ETB',
            'areaServed'         => ['@type'=>'Place','name'=>'Alamata Town, Tigray, Ethiopia'],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}</script>

    {{-- ── Favicon ── --}}
    <link rel="icon" type="image/png" href="{{ !empty($settings['site_favicon']) ? $settings['site_favicon'] : asset('images/semere_logo.png') }}">
    <link rel="apple-touch-icon" href="{{ !empty($settings['site_favicon']) ? $settings['site_favicon'] : asset('images/semere_logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>html,body{margin:0!important;padding:0!important;}</style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:  { DEFAULT: '#035829', 50: '#f0fdf4', 100: '#dcfce7', 500: '#16a34a', 600: '#035829', 700: '#014d23' },
                        accent:   { DEFAULT: '#F50000', 600: '#F50000', 700: '#cc0000' },
                        hospital: { light: '#f0fdf4', dark: '#012a14' }
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        html { scroll-behavior: smooth; }
        .hero-gradient { background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #f0fdf4 100%); }
        .card-hover { transition: all .3s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(3,88,41,.12); }

        /* ── Nav base link ── */
        .nav-link { position: relative; white-space: nowrap; }
        .nav-link::after {
            content:''; position:absolute; bottom:-2px; left:50%;
            transform:translateX(-50%);
            width:0; height:2px; background:#035829;
            border-radius:2px; transition: width .25s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width:80%; }

        /* ── Dropdown wrapper ── */
        .nav-dropdown { position: relative; }
        .nav-dropdown > .nav-dd-trigger {
            position: relative; display:inline-flex; align-items:center;
            gap:5px; cursor:pointer; white-space:nowrap; background:none; border:none;
        }
        .nav-dropdown > .nav-dd-trigger::after {
            content:''; position:absolute; bottom:-2px; left:50%;
            transform:translateX(-50%);
            width:0; height:2px; background:#035829;
            border-radius:2px; transition: width .25s ease;
        }
        .nav-dropdown:hover > .nav-dd-trigger::after { width:80%; }

        /* chevron spin */
        .nav-dropdown > .nav-dd-trigger .dd-chev { transition: transform .22s ease; }
        .nav-dropdown:hover > .nav-dd-trigger .dd-chev { transform: rotate(180deg); }

        /* ── Dropdown panel ── */
        .nav-dd-panel {
            position:absolute; top:calc(100% + 12px); left:50%;
            transform:translateX(-50%) translateY(6px);
            min-width:230px; background:#fff;
            border:1px solid #e5e7eb; border-radius:16px;
            box-shadow:0 16px 48px rgba(0,0,0,.13);
            padding:8px; z-index:200;
            opacity:0; visibility:hidden; pointer-events:none;
            transition: opacity .18s ease, transform .18s ease;
        }
        .nav-dropdown:hover > .nav-dd-panel,
        .nav-dropdown:focus-within > .nav-dd-panel {
            opacity:1; visibility:visible; pointer-events:auto;
            transform:translateX(-50%) translateY(0);
        }
        .nav-dd-panel::before {
            content:''; position:absolute; top:-5px; left:50%;
            width:10px; height:10px; background:#fff;
            border-left:1px solid #e5e7eb; border-top:1px solid #e5e7eb;
            transform:translateX(-50%) rotate(45deg);
        }
        .nav-dd-item {
            display:flex; align-items:center; gap:10px;
            padding:9px 12px; border-radius:10px;
            font-size:.82rem; font-weight:500; color:#374151;
            text-decoration:none; transition: background .15s, color .15s;
        }
        .nav-dd-item:hover { background:#f0fdf4; color:#035829; }
        .nav-dd-item .dd-icon {
            width:28px; height:28px; border-radius:7px;
            background:#f0fdf4; color:#035829;
            display:flex; align-items:center; justify-content:center;
            font-size:.7rem; flex-shrink:0; transition: background .15s;
        }
        .nav-dd-item:hover .dd-icon { background:#dcfce7; }
        .nav-dd-divider { height:1px; background:#f3f4f6; margin:4px 6px; }

        /* ── CTA button ── */
        .btn-primary { background: linear-gradient(135deg,#035829,#014d23); transition: all .3s; }
        .btn-primary:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(3,88,41,.4); }

        /* nav vertical separator */
        .nav-sep { width:1px; height:22px; background:#e5e7eb; flex-shrink:0; margin:0 4px; }

        /* ── Misc ── */
        .section-badge { background:rgba(3,88,41,.1); color:#035829; display:inline-flex; align-items:center; gap:6px; padding:6px 16px; border-radius:50px; font-size:.8rem; font-weight:600; letter-spacing:.05em; text-transform:uppercase; }
        .star { color:#f59e0b; }
        [x-cloak] { display: none !important; }
        body { overflow-x: hidden; margin: 0; padding: 0; }
        * { box-sizing: border-box; }
        img { max-width: 100%; }
        input, select, textarea, button { max-width: 100%; box-sizing: border-box; }

        /* ── Mobile accordion ── */
        .mobile-acc-content { max-height:0; overflow:hidden; transition: max-height .28s ease; }
        .mobile-acc-content.open { max-height:500px; }
        .mobile-acc-btn .acc-chevron { transition: transform .25s; }
        .mobile-acc-btn.open .acc-chevron { transform: rotate(180deg); }

        /* ── Mobile menu slide ── */
        #mobileMenu { transition: none; }

        @media (max-width: 640px) { .hero-gradient { min-height: auto; } }
    </style>
    @stack('styles')
</head>
<body class="font-sans bg-white text-gray-800 m-0 p-0">

{{-- ═══ PAGE LOADER ═══ --}}
<div id="pageLoader"
     style="position:fixed;inset:0;z-index:99999;
            background:linear-gradient(135deg,#012a14 0%,#035829 50%,#047a38 100%);
            display:flex;flex-direction:column;align-items:center;justify-content:center;
            transition:opacity .5s ease, visibility .5s ease;">

    {{-- Logo + Medical cross with pulse rings --}}
    <div style="position:relative;width:110px;height:110px;margin-bottom:24px;">

        {{-- Outer pulse rings --}}
        <div style="position:absolute;inset:-20px;border-radius:50%;
                    border:2px solid rgba(255,255,255,0.12);
                    animation:loaderRing 2s ease-out infinite;"></div>
        <div style="position:absolute;inset:-10px;border-radius:50%;
                    border:2px solid rgba(255,255,255,0.18);
                    animation:loaderRing 2s ease-out infinite .4s;"></div>

        {{-- Circle background --}}
        <div style="position:absolute;inset:0;border-radius:50%;
                    background:rgba(255,255,255,0.12);
                    backdrop-filter:blur(4px);
                    border:2px solid rgba(255,255,255,0.3);"></div>

        {{-- Hospital logo --}}
        <img src="{{ !empty($settings['site_logo']) ? $settings['site_logo'] : asset('images/semere_logo.png') }}"
             style="position:absolute;inset:0;width:100%;height:100%;
                    object-fit:contain;padding:18px;border-radius:50%;"
             alt="Semere Primary Hospital"
             onerror="this.style.display='none';document.getElementById('loaderCross').style.display='block';">

        {{-- Fallback: Medical cross (shown if logo fails) --}}
        <svg id="loaderCross"
             style="display:none;position:absolute;inset:0;width:100%;height:100%;padding:24px;"
             viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="22" y="4" width="16" height="52" rx="4" fill="white"/>
            <rect x="4" y="22" width="52" height="16" rx="4" fill="white"/>
        </svg>

        {{-- Pulse overlay --}}
        <div style="position:absolute;inset:0;border-radius:50%;
                    background:rgba(99,179,237,0.2);
                    animation:loaderPulse 1.8s ease-in-out infinite;"></div>
    </div>

    {{-- Hospital name + tagline --}}
    <div style="text-align:center;">
        <div style="color:#fff;font-size:1.2rem;font-weight:800;
                    letter-spacing:.04em;margin-bottom:4px;
                    animation:loaderFade 1.2s ease-in-out infinite alternate;">
            Semere Primary Hospital
        </div>
        <div style="color:rgba(191,219,254,0.9);font-size:.82rem;font-weight:500;
                    font-style:italic;margin-bottom:24px;letter-spacing:.02em;">
            Your Lifelong Partner in Health
        </div>

        {{-- Progress bar --}}
        <div style="width:180px;height:3px;background:rgba(255,255,255,0.15);
                    border-radius:50px;overflow:hidden;margin:0 auto;">
            <div style="height:100%;background:linear-gradient(90deg,#60a5fa,#fff,#60a5fa);
                        border-radius:50px;width:40%;
                        animation:loaderBar 1.4s ease-in-out infinite;"></div>
        </div>
    </div>
</div>

<style>
@keyframes loaderPulse {
    0%,100% { transform:scale(1);   opacity:.4; }
    50%      { transform:scale(1.4); opacity:0;  }
}
@keyframes loaderRing {
    0%   { transform:scale(.8); opacity:.6; }
    100% { transform:scale(1.6); opacity:0; }
}
@keyframes loaderBar {
    0%   { transform:translateX(-100%); }
    50%  { transform:translateX(150%);  }
    100% { transform:translateX(350%);  }
}
@keyframes loaderFade {
    from { opacity:.7; }
    to   { opacity:1;  }
}
</style>

<script>
(function() {
    // Hide loader when page is fully loaded
    function hideLoader() {
        var loader = document.getElementById('pageLoader');
        if (!loader) return;
        loader.style.opacity = '0';
        loader.style.visibility = 'hidden';
        setTimeout(function() { loader.style.display = 'none'; }, 500);
    }
    if (document.readyState === 'complete') {
        setTimeout(hideLoader, 300);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideLoader, 300);
        });
        // Safety fallback — never show more than 4 seconds
        setTimeout(hideLoader, 4000);
    }
})();
</script>

{{-- Top Bar --}}
<div class="bg-gray-900 text-gray-300 text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-y-1 gap-x-3">
        {{-- Left: contact info --}}
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
            @if(!empty($settings['site_phone']))
            <a href="tel:{{ $settings['site_phone'] }}" class="flex items-center gap-1.5 hover:text-white transition">
                <i class="fas fa-phone text-primary-600 text-xs"></i>
                <span class="hidden sm:inline">{{ $settings['site_phone'] }}</span>
                <span class="sm:hidden">{{ __('site.call') }}</span>
            </a>
            @endif
            @if(!empty($settings['site_email']))
            <a href="mailto:{{ $settings['site_email'] }}" class="hidden sm:flex items-center gap-1.5 hover:text-white transition">
                <i class="fas fa-envelope text-primary-600 text-xs"></i>
                {{ $settings['site_email'] }}
            </a>
            @endif
            @if(!empty($settings['site_hours']))
            <span class="hidden md:flex items-center gap-1.5">
                <i class="fas fa-clock text-primary-600 text-xs"></i>
                {{ $settings['site_hours'] }}
            </span>
            @endif
        </div>

        {{-- Right: language switcher only (no login link) --}}
        <div class="flex items-center gap-1">
            @php $currentLocale = app()->getLocale(); @endphp

            <a href="{{ route('lang.switch', 'en') }}"
               class="px-2 py-0.5 rounded font-semibold transition
                      {{ $currentLocale === 'en' ? 'bg-primary-600 text-white' : 'hover:text-white text-gray-400' }}">
                EN
            </a>
            <span class="text-gray-600">|</span>
            <a href="{{ route('lang.switch', 'am') }}"
               class="px-2 py-0.5 rounded font-semibold transition
                      {{ $currentLocale === 'am' ? 'bg-primary-600 text-white' : 'hover:text-white text-gray-400' }}">
                አማ
            </a>
            <span class="text-gray-600">|</span>
            <a href="{{ route('lang.switch', 'ti') }}"
               class="px-2 py-0.5 rounded font-semibold transition
                      {{ $currentLocale === 'ti' ? 'bg-primary-600 text-white' : 'hover:text-white text-gray-400' }}">
                ትግ
            </a>

            @auth
            <span class="text-gray-600 ml-1">|</span>
            <a href="{{ route('admin.dashboard') }}" class="ml-1 hover:text-white transition">
                <i class="fas fa-user-shield"></i>
            </a>
            @endauth
        </div>
    </div>
</div>

{{-- ═══════════════════════════════ MAIN NAVIGATION ═══════════════════════════════ --}}
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-[0_2px_16px_rgba(0,0,0,0.06)]" role="navigation" aria-label="Main navigation">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 xl:px-8">
        <div class="flex items-center justify-between h-16 md:h-[70px]">

            {{-- ── Logo ── --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0 group" aria-label="Semere Primary Hospital">
                <div class="relative">
                    <img src="{{ (!empty($settings['site_logo'])) ? $settings['site_logo'] : asset('images/semere_logo.png') }}"
                         alt="Semere Primary Hospital"
                         class="w-10 h-10 object-contain rounded-xl shadow-sm group-hover:shadow-md transition-shadow">
                </div>
                <div class="leading-tight">
                    <div class="font-bold text-gray-900 text-sm md:text-[15px] leading-snug">{{ $settings['site_name'] ?? 'Semere Primary Hospital' }}</div>
                    <div class="text-[11px] text-primary-600 font-medium hidden sm:block">{{ $settings['site_tagline'] ?? 'Quality Care, Healthy Community' }}</div>
                </div>
            </a>

            {{-- ── Desktop Nav (≥1024px) ── --}}
            <div class="hidden lg:flex items-center" role="menubar">

                <div class="nav-sep mr-3"></div>

                @php
                    // ── About Us sub-items ──
                    $showOverview   = ($settings['nav_about_show_overview']   ?? '1') === '1';
                    $showMission    = ($settings['nav_about_show_mission']    ?? '1') === '1';
                    $showLeadership = ($settings['nav_about_show_leadership'] ?? '1') === '1';
                    $showFacilities = ($settings['nav_about_show_facilities'] ?? '1') === '1';
                    $showCareers    = ($settings['nav_about_show_careers']    ?? '1') === '1';
                    $anyAboutItem   = $showOverview || $showMission || $showLeadership || $showFacilities || $showCareers;
                    // ── Patient Guide sub-items ──
                    $pgHealthTips   = ($settings['nav_pg_show_health_tips']  ?? '1') === '1';
                    $pgPatientInfo  = ($settings['nav_pg_show_patient_info'] ?? '1') === '1';
                    $pgFaq          = ($settings['nav_pg_show_faq']          ?? '1') === '1';
                    $pgVisiting     = ($settings['nav_pg_show_visiting']     ?? '1') === '1';
                    $pgRights       = ($settings['nav_pg_show_rights']       ?? '1') === '1';
                    $anyPgItem      = $pgHealthTips || $pgPatientInfo || $pgFaq || $pgVisiting || $pgRights;
                    // ── Top-level items ──
                    $navAbout       = ($settings['nav_show_about']          ?? '1') === '1';
                    $navServices    = ($settings['nav_show_services']        ?? '1') === '1';
                    $navDepts       = ($settings['nav_show_departments']     ?? '1') === '1';
                    $navDoctors     = ($settings['nav_show_doctors']         ?? '1') === '1';
                    $navGuide       = ($settings['nav_show_patient_guide']   ?? '1') === '1';
                    $navContact     = ($settings['nav_show_contact']         ?? '1') === '1';
                    $navBookBtn     = ($settings['nav_show_book_btn']        ?? '1') === '1';
                @endphp

                {{-- About Us ▾ --}}
                @if($navAbout)
                    @if($anyAboutItem)
                    <div class="nav-dropdown">
                        <button class="nav-dd-trigger px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('about*')) text-primary-600 @endif">
                            {{ __('site.nav_about') }}
                            <i class="fas fa-chevron-down text-[10px] dd-chev opacity-50"></i>
                        </button>
                        <div class="nav-dd-panel" style="min-width:210px;">
                            @if($showOverview)   <a href="{{ route('about') }}"            class="nav-dd-item"><span class="dd-icon"><i class="fas fa-hospital-alt"></i></span>Hospital Overview</a>@endif
                            @if($showMission)    <a href="{{ route('about.mission') }}"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-bullseye"></i></span>Mission &amp; Vision</a>@endif
                            @if($showLeadership) <a href="{{ route('about.leadership') }}" class="nav-dd-item"><span class="dd-icon"><i class="fas fa-user-tie"></i></span>Hospital Leadership</a>@endif
                            @if($showFacilities) <a href="{{ route('facilities') }}"       class="nav-dd-item"><span class="dd-icon"><i class="fas fa-building"></i></span>Facilities</a>@endif
                            @if($showCareers)    <a href="{{ route('about.careers') }}"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-briefcase"></i></span>Careers</a>@endif
                        </div>
                    </div>
                    @else
                    <a href="{{ route('about') }}" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('about')) text-primary-600 active @endif">{{ __('site.nav_about') }}</a>
                    @endif
                @endif

                {{-- Services --}}
                @if($navServices)
                <a href="{{ route('services') }}" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('services')) text-primary-600 active @endif">{{ __('site.nav_services') }}</a>
                @endif

                {{-- Departments --}}
                @if($navDepts)
                <a href="{{ route('departments') }}" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('departments')) text-primary-600 active @endif">{{ __('site.nav_departments') }}</a>
                @endif

                {{-- Our Doctors --}}
                @if($navDoctors)
                <a href="{{ route('doctors') }}" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('doctors')) text-primary-600 active @endif">{{ __('site.nav_doctors') }}</a>
                @endif

                {{-- Patient Guide ▾ --}}
                @if($navGuide)
                    @if($anyPgItem)
                    <div class="nav-dropdown">
                        <button class="nav-dd-trigger px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors">
                            Patient Guide
                            <i class="fas fa-chevron-down text-[10px] dd-chev opacity-50"></i>
                        </button>
                        <div class="nav-dd-panel" style="min-width:240px;">
                            @if($pgHealthTips)  <a href="{{ route('health.tips') }}"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-heartbeat"></i></span>Health Tips</a>@endif
                            @if($pgPatientInfo) <a href="{{ route('patient.info') }}"   class="nav-dd-item"><span class="dd-icon"><i class="fas fa-info-circle"></i></span>Patient Information</a>@endif
                            @if($pgFaq)         <a href="{{ route('faq') }}"             class="nav-dd-item"><span class="dd-icon"><i class="fas fa-question-circle"></i></span>Frequently Asked Questions</a>@endif
                            @if($pgVisiting)    <a href="{{ route('visiting.hours') }}" class="nav-dd-item"><span class="dd-icon"><i class="fas fa-clock"></i></span>Visiting Hours</a>@endif
                            @if($pgRights)      <a href="{{ route('patient.rights') }}" class="nav-dd-item"><span class="dd-icon"><i class="fas fa-shield-alt"></i></span>Patient Rights</a>@endif
                        </div>
                    </div>
                    @else
                    <a href="{{ route('patient.info') }}" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors">Patient Guide</a>
                    @endif
                @endif

                {{-- News & Events ▾ --}}
                @if(($settings['nav_show_news'] ?? '1') === '1')
                @php
                    $newsShowAll      = ($settings['nav_news_show_all']           ?? '1') === '1';
                    $newsShowEvents   = ($settings['nav_news_show_events']        ?? '1') === '1';
                    $newsShowAnnounce = ($settings['nav_news_show_announcements'] ?? '1') === '1';
                    $newsShowTips     = ($settings['nav_news_show_health_tips']   ?? '1') === '1';
                    $newsShowPress    = ($settings['nav_news_show_press']         ?? '1') === '1';
                    $anyNewsItem      = $newsShowEvents || $newsShowAnnounce || $newsShowTips || $newsShowPress;
                @endphp
                @if($anyNewsItem)
                <div class="nav-dropdown">
                    <button class="nav-dd-trigger px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('news*')) text-primary-600 @endif">
                        News &amp; Events <i class="fas fa-chevron-down text-[10px] dd-chev opacity-50"></i>
                    </button>
                    <div class="nav-dd-panel" style="min-width:220px;">
                        @if($newsShowAll)     <a href="{{ route('news') }}"                          class="nav-dd-item"><span class="dd-icon"><i class="fas fa-newspaper"></i></span>All News &amp; Events</a><div class="nav-dd-divider"></div>@endif
                        @if($newsShowEvents)  <a href="{{ route('news.category','event') }}"         class="nav-dd-item"><span class="dd-icon"><i class="fas fa-calendar"></i></span>Upcoming Events</a>@endif
                        @if($newsShowAnnounce)<a href="{{ route('news.category','announcement') }}"  class="nav-dd-item"><span class="dd-icon"><i class="fas fa-bullhorn"></i></span>Announcements</a>@endif
                        @if($newsShowTips)    <a href="{{ route('news.category','health-tip') }}"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-heartbeat"></i></span>Health Articles</a>@endif
                        @if($newsShowPress)   <a href="{{ route('news.category','press') }}"         class="nav-dd-item"><span class="dd-icon"><i class="fas fa-file-alt"></i></span>Press Releases</a>@endif
                    </div>
                </div>
                @else
                <a href="{{ route('news') }}" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('news*')) text-primary-600 active @endif">News &amp; Events</a>
                @endif
                @endif

                @if($navContact)
                <a href="{{ route('contact') }}" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-green-50/60 transition-colors @if(request()->routeIs('contact')) text-primary-600 active @endif">{{ __('site.nav_contact') }}</a>
                @endif

            </div>{{-- /desktop nav --}}

            {{-- ── Right: CTA + Hamburger ── --}}
            <div class="flex items-center gap-2.5">
                @if($navBookBtn)
                <a href="{{ route('appointment') }}"
                   class="btn-primary text-white rounded-xl font-semibold text-[13px] hidden lg:flex items-center gap-2 px-4 py-2.5 whitespace-nowrap shadow-sm">
                    <i class="fas fa-calendar-check text-xs"></i>
                    {{ __('site.nav_book_appointment') }}
                </a>
                @endif
                <button id="mobileMenuBtn"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-600 hover:text-primary-600 hover:bg-green-50 transition-colors border border-gray-200"
                        aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
                    <i class="fas fa-bars text-base" id="hamburgerIcon"></i>
                </button>
            </div>

        </div>{{-- /flex row --}}

        {{-- ══════════ MOBILE MENU ══════════ --}}
        <div id="mobileMenu" class="hidden lg:hidden">
            <div class="border-t border-gray-100 py-3 space-y-0.5">

                {{-- About Us --}}
                @if($navAbout)
                @if($anyAboutItem)
                <div>
                    <button class="mobile-acc-btn w-full flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors @if(request()->routeIs('about*')) bg-green-50 text-primary-600 @endif"
                            data-target="mob-about">
                        <span class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-hospital-alt text-xs text-primary-500"></i></span>
                            {{ __('site.nav_about') }}
                        </span>
                        <i class="fas fa-chevron-down text-xs acc-chevron text-gray-400"></i>
                    </button>
                    <div id="mob-about" class="mobile-acc-content">
                        <div class="pl-14 pr-4 py-1 space-y-0.5">
                            @if($showOverview)   <a href="{{ route('about') }}"            class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-hospital-alt mr-2 text-primary-300 text-xs"></i>Hospital Overview</a>@endif
                            @if($showMission)    <a href="{{ route('about.mission') }}"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-bullseye mr-2 text-primary-300 text-xs"></i>Mission &amp; Vision</a>@endif
                            @if($showLeadership) <a href="{{ route('about.leadership') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-user-tie mr-2 text-primary-300 text-xs"></i>Hospital Leadership</a>@endif
                            @if($showFacilities) <a href="{{ route('facilities') }}"       class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-building mr-2 text-primary-300 text-xs"></i>Facilities</a>@endif
                            @if($showCareers)    <a href="{{ route('about.careers') }}"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-briefcase mr-2 text-primary-300 text-xs"></i>Careers</a>@endif
                        </div>
                    </div>
                </div>
                @else
                <a href="{{ route('about') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors @if(request()->routeIs('about')) bg-green-50 text-primary-600 @endif">
                    <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-hospital-alt text-xs text-primary-500"></i></span>{{ __('site.nav_about') }}
                </a>
                @endif
                @endif

                {{-- Services --}}
                @if($navServices)
                <a href="{{ route('services') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors @if(request()->routeIs('services')) bg-green-50 text-primary-600 @endif">
                    <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-stethoscope text-xs text-primary-500"></i></span>{{ __('site.nav_services') }}
                </a>
                @endif

                {{-- Departments --}}
                @if($navDepts)
                <a href="{{ route('departments') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors @if(request()->routeIs('departments')) bg-green-50 text-primary-600 @endif">
                    <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-building text-xs text-primary-500"></i></span>{{ __('site.nav_departments') }}
                </a>
                @endif

                {{-- Our Doctors --}}
                @if($navDoctors)
                <a href="{{ route('doctors') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors @if(request()->routeIs('doctors')) bg-green-50 text-primary-600 @endif">
                    <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-user-md text-xs text-primary-500"></i></span>{{ __('site.nav_doctors') }}
                </a>
                @endif

                {{-- Patient Guide --}}
                @if($navGuide && $anyPgItem)
                <div>
                    <button class="mobile-acc-btn w-full flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors"
                            data-target="mob-guide">
                        <span class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-book-medical text-xs text-primary-500"></i></span>
                            Patient Guide
                        </span>
                        <i class="fas fa-chevron-down text-xs acc-chevron text-gray-400"></i>
                    </button>
                    <div id="mob-guide" class="mobile-acc-content">
                        <div class="pl-14 pr-4 py-1 space-y-0.5">
                            @if($pgHealthTips)  <a href="{{ route('health.tips') }}"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-heartbeat mr-2 text-primary-300 text-xs"></i>Health Tips</a>@endif
                            @if($pgPatientInfo) <a href="{{ route('patient.info') }}"   class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-info-circle mr-2 text-primary-300 text-xs"></i>Patient Information</a>@endif
                            @if($pgFaq)         <a href="{{ route('faq') }}"             class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-question-circle mr-2 text-primary-300 text-xs"></i>FAQ</a>@endif
                            @if($pgVisiting)    <a href="{{ route('visiting.hours') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-clock mr-2 text-primary-300 text-xs"></i>Visiting Hours</a>@endif
                            @if($pgRights)      <a href="{{ route('patient.rights') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-shield-alt mr-2 text-primary-300 text-xs"></i>Patient Rights</a>@endif
                        </div>
                    </div>
                </div>
                @endif

                {{-- News & Events (mobile) --}}
                @if(($settings['nav_show_news'] ?? '1') === '1')
                <div>
                    <button class="mobile-acc-btn w-full flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors @if(request()->routeIs('news*')) bg-green-50 text-primary-600 @endif"
                            data-target="mob-news">
                        <span class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-newspaper text-xs text-primary-500"></i></span>
                            News &amp; Events
                        </span>
                        <i class="fas fa-chevron-down text-xs acc-chevron text-gray-400"></i>
                    </button>
                    <div id="mob-news" class="mobile-acc-content">
                        <div class="pl-14 pr-4 py-1 space-y-0.5">
                            <a href="{{ route('news') }}"                          class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-newspaper mr-2 text-primary-300 text-xs"></i>All News</a>
                            <a href="{{ route('news.category','event') }}"         class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-calendar mr-2 text-primary-300 text-xs"></i>Upcoming Events</a>
                            <a href="{{ route('news.category','announcement') }}"  class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-bullhorn mr-2 text-primary-300 text-xs"></i>Announcements</a>
                            <a href="{{ route('news.category','health-tip') }}"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-heartbeat mr-2 text-primary-300 text-xs"></i>Health Articles</a>
                            <a href="{{ route('news.category','press') }}"         class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-green-50 rounded-lg"><i class="fas fa-file-alt mr-2 text-primary-300 text-xs"></i>Press Releases</a>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Contact Us --}}
                @if($navContact)
                <a href="{{ route('contact') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-primary-600 transition-colors @if(request()->routeIs('contact')) bg-green-50 text-primary-600 @endif">
                    <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-envelope text-xs text-primary-500"></i></span>{{ __('site.nav_contact') }}
                </a>
                @endif

                {{-- Book Appointment CTA --}}
                @if($navBookBtn)
                <div class="pt-2 pb-1 px-1">
                    <a href="{{ route('appointment') }}" class="btn-primary text-white flex items-center justify-center gap-2 py-3 rounded-xl font-semibold text-sm shadow-sm">
                        <i class="fas fa-calendar-check"></i> {{ __('site.nav_book_appointment') }}
                    </a>
                </div>
                @endif
            </div>
        </div>{{-- /mobileMenu --}}

    </div>{{-- /container --}}
</nav>

{{-- Page Content --}}
@yield('content')

{{-- Footer --}}
<footer class="bg-gray-900 text-gray-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 pb-12 border-b border-gray-700">
            {{-- Brand --}}
            <div class="col-span-2 lg:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ (!empty($settings['site_logo'])) ? $settings['site_logo'] : asset('images/semere_logo.png') }}"
                         alt="Semere Primary Hospital Logo"
                         class="w-10 h-10 object-contain rounded-xl">
                    <div>
                        <div class="font-bold text-white">{{ $settings['site_name'] ?? 'Semere Primary Hospital' }}</div>
                        <div class="text-xs text-gray-400">{{ $settings['site_tagline'] ?? 'Quality Care, Healthy Community' }}</div>
                    </div>
                </div>
                <p class="text-sm leading-relaxed mb-5">{{ $settings['site_tagline'] ?? 'Your Health, Our Priority' }}</p>
                @if(!empty($settings['site_facebook']) || !empty($settings['site_instagram']) || !empty($settings['site_twitter']) || !empty($settings['site_whatsapp']) || !empty($settings['site_telegram']))
                <div class="flex gap-3">
                    @if(!empty($settings['site_whatsapp']))
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['site_whatsapp']) }}" target="_blank" rel="noopener" class="w-9 h-9 bg-gray-700 hover:bg-green-600 rounded-lg flex items-center justify-center transition"><i class="fab fa-whatsapp text-sm"></i></a>
                    @endif
                    @if(!empty($settings['site_telegram']))
                    <a href="https://t.me/{{ ltrim($settings['site_telegram'], '@') }}" target="_blank" rel="noopener" class="w-9 h-9 bg-gray-700 hover:bg-sky-500 rounded-lg flex items-center justify-center transition"><i class="fab fa-telegram-plane text-sm"></i></a>
                    @endif
                    @if(!empty($settings['site_facebook']))
                    <a href="{{ $settings['site_facebook'] }}" target="_blank" rel="noopener" class="w-9 h-9 bg-gray-700 hover:bg-primary-600 rounded-lg flex items-center justify-center transition"><i class="fab fa-facebook-f text-sm"></i></a>
                    @endif
                    @if(!empty($settings['site_instagram']))
                    <a href="{{ $settings['site_instagram'] }}" target="_blank" rel="noopener" class="w-9 h-9 bg-gray-700 hover:bg-primary-600 rounded-lg flex items-center justify-center transition"><i class="fab fa-instagram text-sm"></i></a>
                    @endif
                    @if(!empty($settings['site_twitter']))
                    <a href="{{ $settings['site_twitter'] }}" target="_blank" rel="noopener" class="w-9 h-9 bg-gray-700 hover:bg-primary-600 rounded-lg flex items-center justify-center transition"><i class="fab fa-twitter text-sm"></i></a>
                    @endif
                </div>
                @endif
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="font-semibold text-white mb-4">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}"             class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Home</a></li>
                    <li><a href="{{ route('about') }}"            class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>About Us</a></li>
                    <li><a href="{{ route('about.mission') }}"    class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Mission &amp; Vision</a></li>
                    <li><a href="{{ route('about.leadership') }}" class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Leadership</a></li>
                    <li><a href="{{ route('services') }}"         class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Services</a></li>
                    <li><a href="{{ route('doctors') }}"          class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Our Doctors</a></li>
                    <li><a href="{{ route('facilities') }}"       class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Departments</a></li>
                    <li><a href="{{ route('about.careers') }}"   class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Careers</a></li>
                </ul>
            </div>

            {{-- Patient Guide --}}
            <div>
                <h4 class="font-semibold text-white mb-4">Patient Guide</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('health.tips') }}"     class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Health Tips</a></li>
                    <li><a href="{{ route('patient.info') }}"    class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Patient Information</a></li>
                    <li><a href="{{ route('faq') }}"              class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>FAQ</a></li>
                    <li><a href="{{ route('visiting.hours') }}"  class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Visiting Hours</a></li>
                    <li><a href="{{ route('patient.rights') }}"  class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Patient Rights</a></li>
                    <li><a href="{{ route('appointment') }}"     class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Book Appointment</a></li>
                    <li><a href="{{ route('contact') }}"         class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Contact Us</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="font-semibold text-white mb-4">Contact Us</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex gap-3"><i class="fas fa-map-marker-alt text-primary-500 mt-1 w-4"></i><span>{{ $settings['site_address'] ?? '' }}</span></li>
                    <li class="flex gap-3"><i class="fas fa-phone text-primary-500 mt-1 w-4"></i><a href="tel:{{ $settings['site_phone'] ?? '' }}" class="hover:text-white">{{ $settings['site_phone'] ?? '' }}</a></li>
                    <li class="flex gap-3"><i class="fas fa-envelope text-primary-500 mt-1 w-4"></i><a href="mailto:{{ $settings['site_email'] ?? '' }}" class="hover:text-white">{{ $settings['site_email'] ?? '' }}</a></li>
                    <li class="flex gap-3"><i class="fas fa-clock text-primary-500 mt-1 w-4"></i><span>{{ $settings['site_hours'] ?? '' }}</span></li>
                    <li class="mt-4">
                        <a href="{{ route('appointment') }}" class="btn-primary text-white px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 justify-center w-full">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}. All rights reserved.</p>
            <p>Built by <a href="#" class="text-blue-400 hover:text-white transition font-semibold">Swift Plus Digital Marketing</a></p>
        </div>
    </div>
</footer>

<script>
(function () {
    // ── Hamburger toggle ──────────────────────────────────
    const btn        = document.getElementById('mobileMenuBtn');
    const menu       = document.getElementById('mobileMenu');
    const icon       = document.getElementById('hamburgerIcon');

    btn.addEventListener('click', function () {
        const isOpen = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden');
        // swap bars ↔ times
        icon.classList.toggle('fa-bars',  isOpen);
        icon.classList.toggle('fa-times', !isOpen);
        btn.setAttribute('aria-expanded', String(!isOpen));
    });

    // close menu when a plain link inside it is clicked
    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            menu.classList.add('hidden');
            icon.classList.add('fa-bars');
            icon.classList.remove('fa-times');
            btn.setAttribute('aria-expanded', 'false');
        });
    });

    // ── Mobile accordion ──────────────────────────────────
    document.querySelectorAll('.mobile-acc-btn').forEach(function (accBtn) {
        accBtn.addEventListener('click', function () {
            const targetId = accBtn.getAttribute('data-target');
            const content  = document.getElementById(targetId);
            const isOpen   = content.classList.contains('open');

            // close all others first
            document.querySelectorAll('.mobile-acc-content').forEach(function (c) {
                c.classList.remove('open');
            });
            document.querySelectorAll('.mobile-acc-btn').forEach(function (b) {
                b.classList.remove('open');
            });

            if (!isOpen) {
                content.classList.add('open');
                accBtn.classList.add('open');
            }
        });
    });

    // ── Desktop dropdown keyboard accessibility ───────────
    document.querySelectorAll('.nav-dropdown').forEach(function (dd) {
        const trigger = dd.querySelector('.nav-dd-trigger');
        if (!trigger) return;
        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                dd.classList.toggle('force-open');
            }
            if (e.key === 'Escape') {
                dd.classList.remove('force-open');
            }
        });
    });

    // ── Close desktop dropdowns on outside click ─────────
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.nav-dropdown')) {
            document.querySelectorAll('.nav-dropdown').forEach(function (dd) {
                dd.classList.remove('force-open');
            });
        }
    });
})();
</script>
@stack('scripts')
<x-ai-chat />
</body>
</html>
