@extends('layouts.admin')
@section('title', 'Site Settings')
@section('page-title', 'Site Settings')
@section('page-subtitle', 'Control every piece of content shown on the public website')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="mt-5" id="settingsForm" novalidate enctype="multipart/form-data">
    @csrf

    {{-- ── Tab Buttons ── --}}
    <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-4 mb-6">
        @foreach([
            ['general',    'fas fa-globe',          'General'],
            ['hero',       'fas fa-home',            'Hero'],
            ['about',      'fas fa-info-circle',     'About'],
            ['why',        'fas fa-star',            'Why Choose Us'],
            ['appt',       'fas fa-calendar-check',  'Appointment'],
            ['navigation', 'fas fa-bars',            'Navigation'],
            ['social',     'fab fa-facebook',        'Social Media'],
        ] as [$tid, $icon, $tlabel])
        <button type="button" onclick="switchTab('{{ $tid }}')" id="tab-btn-{{ $tid }}"
                class="tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition
                       {{ $tid === 'general' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <i class="{{ $icon }} text-xs"></i> {{ $tlabel }}
        </button>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════
         GENERAL
    ══════════════════════════════════════════ --}}
    <div id="tab-general" class="tab-panel space-y-5">
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <i class="fas fa-globe text-blue-500"></i> Hospital Information
            </h3>
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Hospital Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}"
                           placeholder="Semere Primary Hospital"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}"
                           placeholder="Quality Care, Healthy Community"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                    <input type="text" name="site_phone" value="{{ $settings['site_phone'] ?? '' }}"
                           placeholder="+251 ..."
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                    <input type="text" name="site_email" value="{{ $settings['site_email'] ?? '' }}"
                           placeholder="info@semerehospital.com"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Working Hours</label>
                    <input type="text" name="site_hours" value="{{ $settings['site_hours'] ?? '' }}"
                           placeholder="Mon-Sat: 8:00am - 8:00pm | Emergency: 24/7"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Address</label>
                    <input type="text" name="site_address" value="{{ $settings['site_address'] ?? '' }}"
                           placeholder="Asmara, Eritrea"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>
        </div>

        {{-- Logo & Favicon --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <i class="fas fa-image text-blue-500"></i> Logo &amp; Favicon
            </h3>
            <div class="grid sm:grid-cols-2 gap-6">
                {{-- Logo --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Hospital Logo</label>
                    @if(!empty($settings['site_logo']))
                    <div class="mb-3 p-3 bg-slate-50 rounded-xl border border-slate-200 inline-flex items-center gap-3">
                        <img src="{{ $settings['site_logo'] }}" alt="Logo" class="h-12 object-contain">
                        <span class="text-xs text-slate-400">Current logo</span>
                    </div>
                    @endif
                    <div class="space-y-2">
                        <input type="file" name="site_logo_file" accept="image/png,image/jpeg,image/svg+xml,image/webp"
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500">
                        <p class="text-xs text-slate-400">Upload PNG, SVG or JPG — OR paste a URL below</p>
                        <input type="text" name="site_logo"
                               value="{{ $settings['site_logo'] ?? '/images/semere_logo.png' }}"
                               placeholder="/images/semere_logo.png"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                {{-- Favicon --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Favicon <span class="text-slate-400 font-normal">(browser tab icon)</span></label>
                    @if(!empty($settings['site_favicon']))
                    <div class="mb-3 p-3 bg-slate-50 rounded-xl border border-slate-200 inline-flex items-center gap-3">
                        <img src="{{ $settings['site_favicon'] }}" alt="Favicon" class="h-8 w-8 object-contain">
                        <span class="text-xs text-slate-400">Current favicon</span>
                    </div>
                    @endif
                    <div class="space-y-2">
                        <input type="file" name="site_favicon_file" accept="image/png,image/jpeg,image/x-icon,image/svg+xml"
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500">
                        <p class="text-xs text-slate-400">Upload PNG, ICO or SVG — OR paste a URL below</p>
                        <input type="text" name="site_favicon"
                               value="{{ $settings['site_favicon'] ?? '/images/semere_logo.png' }}"
                               placeholder="/images/semere_logo.png"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Map Location --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-map-marker-alt text-blue-500"></i> Map Location
            </h3>
            <p class="text-xs text-slate-500 mb-4">These coordinates are displayed on the Contact page map. Find them at <a href="https://www.openstreetmap.org" target="_blank" class="text-blue-500 underline">openstreetmap.org</a> — right-click any location and copy the coordinates.</p>
            <div class="grid sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Latitude</label>
                    <input type="text" name="site_lat" value="{{ $settings['site_lat'] ?? '12.7922' }}"
                           placeholder="e.g. 12.7922"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Longitude</label>
                    <input type="text" name="site_lng" value="{{ $settings['site_lng'] ?? '39.5581' }}"
                           placeholder="e.g. 39.5581"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Zoom Level (1–19)</label>
                    <input type="number" name="site_map_zoom" min="1" max="19"
                           value="{{ $settings['site_map_zoom'] ?? '17' }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Google Maps Link
                        <span class="text-slate-400 font-normal text-xs ml-1">— paste your Google Maps share link for the "Get Directions" button</span>
                    </label>
                    <input type="text" name="site_maps_url"
                           value="{{ $settings['site_maps_url'] ?? 'https://maps.app.goo.gl/TFNVRMqUyubFV62c7' }}"
                           placeholder="https://maps.app.goo.gl/..."
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>
        </div>

        {{-- Browser Tab Title --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-window-maximize text-blue-500"></i> Browser Tab Title Format
            </h3>
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Separator between page name and site name</label>
                    <input type="text" name="site_title_separator"
                           value="{{ $settings['site_title_separator'] ?? ' - ' }}"
                           placeholder=" - "
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                           oninput="updateTitlePreview(this.value)">
                    <p class="text-xs text-slate-400 mt-2">
                        Options you can use:
                        <button type="button" onclick="setTitleSep(' - ')" class="bg-slate-100 hover:bg-blue-100 px-2 py-0.5 rounded text-xs font-mono ml-1"> - </button>
                        <button type="button" onclick="setTitleSep(' | ')" class="bg-slate-100 hover:bg-blue-100 px-2 py-0.5 rounded text-xs font-mono ml-1"> | </button>
                        <button type="button" onclick="setTitleSep(' :: ')" class="bg-slate-100 hover:bg-blue-100 px-2 py-0.5 rounded text-xs font-mono ml-1"> :: </button>
                    </p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                    <p class="text-xs font-bold text-slate-500 uppercase mb-3">Live Preview</p>
                    <div class="flex items-center gap-2 bg-white rounded-lg px-3 py-2 border border-slate-200 shadow-sm">
                        <div class="w-3 h-3 bg-blue-500 rounded-full flex-shrink-0"></div>
                        <span class="text-sm text-slate-700 truncate" id="titlePreviewText">
                            About Us<span id="titleSepPreview">{{ $settings['site_title_separator'] ?? ' - ' }}</span>{{ $settings['site_name'] ?? 'Semere Primary Hospital' }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-2">This is how it looks in the browser tab on every page.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         HERO
    ══════════════════════════════════════════ --}}
    <div id="tab-hero" class="tab-panel space-y-5" style="display:none;">

        {{-- Hero Style Selector --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-paint-brush text-blue-500"></i> Hero Style
            </h3>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach([
                    ['circles','fas fa-circle','bg-blue-100','text-blue-600','Style 1  -  Circular Images','Large circle + 2 small circles'],
                    ['slider', 'fas fa-images','bg-purple-100','text-purple-600','Style 2  -  Image Slider','Full-screen 3-slide slider'],
                    ['split',  'fas fa-columns','bg-indigo-100','text-indigo-600','Style 3  -  Split Panel','Light bg + photo, 3 slides'],
                ] as [$val,$icon,$ibg,$icol,$title,$sub])
                <label onclick="selectHeroStyle('{{ $val }}')" class="cursor-pointer">
                    <input type="radio" name="hero_style" value="{{ $val }}" class="sr-only"
                           @checked(($settings['hero_style'] ?? 'circles') === $val)>
                    <div id="style-opt-{{ $val }}"
                         class="border-2 rounded-2xl p-4 transition-all
                                {{ ($settings['hero_style'] ?? 'circles') === $val ? 'border-blue-600 bg-blue-50' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 {{ $ibg }} rounded-xl flex items-center justify-center">
                                <i class="{{ $icon }} {{ $icol }} text-xs"></i>
                            </div>
                            <div id="check-{{ $val }}" class="ml-auto w-5 h-5 bg-blue-600 rounded-full items-center justify-center
                                         {{ ($settings['hero_style'] ?? 'circles') === $val ? 'flex' : 'hidden' }}">
                                <i class="fas fa-check text-white text-[9px]"></i>
                            </div>
                        </div>
                        <div class="font-bold text-slate-800 text-sm">{{ $title }}</div>
                        <div class="text-xs text-slate-400">{{ $sub }}</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Common text --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <i class="fas fa-font text-emerald-500"></i> Hero Text Content
            </h3>
            <div class="space-y-5">
                <x-lang-input label="Badge Text" name="hero_badge"
                    :value="$settings['hero_badge'] ?? ''"
                    :value_am="$settings['hero_badge_am'] ?? ''"
                    :value_ti="$settings['hero_badge_ti'] ?? ''"
                    placeholder_en="e.g. Quality Care, Healthy Community" />

                <x-lang-input label="Heading Line 1" name="hero_heading1"
                    :value="$settings['hero_heading1'] ?? ''"
                    :value_am="$settings['hero_heading1_am'] ?? ''"
                    :value_ti="$settings['hero_heading1_ti'] ?? ''"
                    placeholder_en="e.g. Your Health" />

                <x-lang-input label="Heading Line 2 (blue highlight)" name="hero_heading2"
                    :value="$settings['hero_heading2'] ?? ''"
                    :value_am="$settings['hero_heading2_am'] ?? ''"
                    :value_ti="$settings['hero_heading2_ti'] ?? ''"
                    placeholder_en="e.g. Our Commitment" />

                <x-lang-input label="Button Text" name="hero_btn_text"
                    :value="$settings['hero_btn_text'] ?? ''"
                    :value_am="$settings['hero_btn_text_am'] ?? ''"
                    :value_ti="$settings['hero_btn_text_ti'] ?? ''"
                    placeholder_en="Book Appointment" />

                <x-lang-input label="Description" name="hero_description" type="textarea"
                    :value="$settings['hero_description'] ?? ''"
                    :value_am="$settings['hero_description_am'] ?? ''"
                    :value_ti="$settings['hero_description_ti'] ?? ''" />

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Trusted Count</label>
                        <input type="text" name="hero_trusted" value="{{ $settings['hero_trusted'] ?? '20,000+' }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Rating</label>
                        <input type="text" name="hero_rating" value="{{ $settings['hero_rating'] ?? '4.8' }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Reviews Text</label>
                        <input type="text" name="hero_reviews" value="{{ $settings['hero_reviews'] ?? '3.2k Reviews' }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Style 1 images --}}
        <div id="panel-circles" class="admin-card p-6 {{ ($settings['hero_style'] ?? 'circles') !== 'circles' ? 'hidden' : '' }}">
            <h3 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <i class="fas fa-circle text-blue-500"></i> Style 1  -  Circular Images
            </h3>
            <div class="space-y-4">
                @foreach([
                    ['hero_image',  'hero_img_prev',  'Main Large Circle Image'],
                    ['hero_image2', 'hero_img2_prev', 'Top-Right Small Circle'],
                    ['hero_image3', 'hero_img3_prev', 'Bottom-Left Small Circle'],
                ] as [$key,$prevId,$lbl])
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ $lbl }}</label>
                    <input type="url" name="{{ $key }}" value="{{ $settings[$key] ?? '' }}"
                           placeholder="https://..." id="{{ $key }}_input"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                           oninput="previewImg('{{ $prevId }}', this.value)">
                    <img id="{{ $prevId }}" src="{{ $settings[$key] ?? '' }}"
                         class="mt-2 h-16 w-16 rounded-full object-cover border border-slate-200 {{ empty($settings[$key]) ? 'hidden' : '' }}">
                </div>
                @endforeach
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Satisfaction %</label>
                        <input type="text" name="hero_satisfaction" value="{{ $settings['hero_satisfaction'] ?? '99.8%' }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Satisfaction Label</label>
                        <input type="text" name="hero_satisfaction_lbl" value="{{ $settings['hero_satisfaction_lbl'] ?? 'Patient Satisfaction' }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Style 2 & 3 slides --}}
        <div id="panel-slider" class="admin-card p-6 {{ ($settings['hero_style'] ?? 'circles') === 'circles' ? 'hidden' : '' }}">
            <h3 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <i class="fas fa-images text-purple-500"></i> Slider / Split Panel  -  3 Slides
            </h3>
            <div class="space-y-5">
                @foreach([
                    [1,'hero_slide1_image','hero_slide1_badge','Slide 1 (shown first)'],
                    [2,'hero_slide2_image','hero_slide2_badge','Slide 2'],
                    [3,'hero_slide3_image','hero_slide3_badge','Slide 3'],
                    [4,'hero_slide4_image','hero_slide4_badge','Slide 4 (optional)'],
                    [5,'hero_slide5_image','hero_slide5_badge','Slide 5 (optional)'],
                ] as [$n,$imgKey,$badgeKey,$lbl])
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <p class="text-xs font-bold text-slate-500 uppercase flex items-center gap-2">
                        <span class="w-5 h-5 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-[10px] font-black">{{ $n }}</span>
                        {{ $lbl }}
                    </p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Background Image</label>
                        {{-- File upload --}}
                        <input type="file" name="hero_slide{{ $n }}_image_file" accept="image/*"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                        <p class="text-xs text-slate-400 mb-1">Upload image (1920x800px recommended) — OR paste URL below</p>
                        <input type="text" name="{{ $imgKey }}" value="{{ $settings[$imgKey] ?? '' }}"
                               placeholder="https://... or leave empty if uploading"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500"
                               oninput="previewImg('slide{{ $n }}_prev', this.value)">
                        @if(!empty($settings[$imgKey]))
                        <img id="slide{{ $n }}_prev" src="{{ $settings[$imgKey] }}"
                             class="mt-2 h-20 w-40 rounded-xl object-cover border border-slate-200">
                        @else
                        <img id="slide{{ $n }}_prev" src=""
                             class="mt-2 h-20 w-40 rounded-xl object-cover border border-slate-200 hidden">
                        @endif
                    </div>
                    <div class="bg-blue-50 rounded-xl p-3 border border-blue-100">
                        <label class="block text-xs font-semibold text-blue-700 mb-1">
                            <i class="fas fa-mobile-alt text-xs mr-1"></i> Mobile Image (optional)
                        </label>
                        <input type="file" name="hero_slide{{ $n }}_mobile_file" accept="image/*"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                        <p class="text-xs text-slate-400 mb-1">Portrait/square (600x900px recommended) — shows on phones only</p>
                        <input type="text" name="hero_slide{{ $n }}_mobile"
                               value="{{ $settings['hero_slide'.$n.'_mobile'] ?? '' }}"
                               placeholder="https://... or leave empty if uploading"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        <p class="text-[11px] text-slate-400 mt-1">If empty, desktop image is used on mobile too.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Slide Badge Label</label>
                        <input type="text" name="{{ $badgeKey }}" value="{{ $settings[$badgeKey] ?? '' }}"
                               placeholder="e.g. Quality Care"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    </div>

                    {{-- Heading --}}
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Heading Line 1</label>
                            <input type="text" name="hero_slide{{ $n }}_heading1"
                                   value="{{ $settings['hero_slide'.$n.'_heading1'] ?? '' }}"
                                   placeholder="e.g. Your Health"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Heading Line 2</label>
                            <input type="text" name="hero_slide{{ $n }}_heading2"
                                   value="{{ $settings['hero_slide'.$n.'_heading2'] ?? '' }}"
                                   placeholder="e.g. Our Commitment"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
                        <textarea name="hero_slide{{ $n }}_description" rows="2"
                                  placeholder="Short description for this slide..."
                                  class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ $settings['hero_slide'.$n.'_description'] ?? '' }}</textarea>
                    </div>

                    {{-- Button text + URLs --}}
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Button 1 Text</label>
                            <input type="text" name="hero_slide{{ $n }}_btn1"
                                   value="{{ $settings['hero_slide'.$n.'_btn1'] ?? '' }}"
                                   placeholder="e.g. Book Appointment"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Button 2 Text</label>
                            <input type="text" name="hero_slide{{ $n }}_btn2"
                                   value="{{ $settings['hero_slide'.$n.'_btn2'] ?? '' }}"
                                   placeholder="e.g. Our Services"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Button 1 URL</label>
                            <input type="text" name="hero_slide{{ $n }}_btn1_url"
                                   value="{{ $settings['hero_slide'.$n.'_btn1_url'] ?? '/appointment' }}"
                                   placeholder="/appointment"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Button 2 URL</label>
                            <input type="text" name="hero_slide{{ $n }}_btn2_url"
                                   value="{{ $settings['hero_slide'.$n.'_btn2_url'] ?? '/services' }}"
                                   placeholder="/services"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         ABOUT
    ══════════════════════════════════════════ --}}
    <div id="tab-about" class="tab-panel space-y-5" style="display:none;">

        {{-- About main content --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-purple-500"></i> About Section (Homepage + About page)
            </h3>
            <div class="space-y-5">
                <x-lang-input label="Badge Text" name="about_badge"
                    :value="$settings['about_badge'] ?? ''"
                    :value_am="$settings['about_badge_am'] ?? ''"
                    :value_ti="$settings['about_badge_ti'] ?? ''"
                    placeholder_en="About Semere Primary Hospital" />

                <x-lang-input label="Heading" name="about_heading"
                    :value="$settings['about_heading'] ?? ''"
                    :value_am="$settings['about_heading_am'] ?? ''"
                    :value_ti="$settings['about_heading_ti'] ?? ''"
                    placeholder_en="Dedicated to Your Health & Well-Being" />

                <x-lang-input label="Description" name="about_description" type="textarea"
                    :value="$settings['about_description'] ?? ''"
                    :value_am="$settings['about_description_am'] ?? ''"
                    :value_ti="$settings['about_description_ti'] ?? ''" />

                <x-lang-input label="Mission Statement" name="about_mission" type="textarea"
                    :value="$settings['about_mission'] ?? ''"
                    :value_am="$settings['about_mission_am'] ?? ''"
                    :value_ti="$settings['about_mission_ti'] ?? ''" />

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">About Image</label>
                    @if(!empty($settings['about_image']))
                    <div class="mb-3">
                        <img src="{{ $settings['about_image'] }}" class="h-28 rounded-xl object-cover border border-slate-200" alt="About image">
                    </div>
                    @endif
                    <input type="file" name="about_image_file" accept="image/*"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                    <p class="text-xs text-slate-400 mb-2">Upload image (800×1000px recommended) — OR paste URL below</p>
                    <input type="text" name="about_image" value="{{ $settings['about_image'] ?? '' }}"
                           placeholder="https://... or leave empty if uploading"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                           oninput="previewImg('about_img_prev', this.value)">
                    <img id="about_img_prev" src="{{ $settings['about_image'] ?? '' }}"
                         class="mt-2 h-28 rounded-xl object-cover border border-slate-200 {{ empty($settings['about_image']) ? 'hidden' : '' }}">
                </div>

                {{-- Stats --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach([
                        ['about_stat1_num','about_stat1_lbl','Stat 1  -  Years'],
                        ['about_stat2_num','about_stat2_lbl','Stat 2  -  Specialists'],
                        ['about_stat3_num','about_stat3_lbl','Stat 3  -  Patients'],
                        ['about_stat4_num','about_stat4_lbl','Stat 4  -  Departments'],
                    ] as [$numKey,$lblKey,$grp])
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                        <p class="text-xs font-bold text-slate-500 uppercase">{{ $grp }}</p>
                        <input type="text" name="{{ $numKey }}" value="{{ $settings[$numKey] ?? '' }}"
                               placeholder="e.g. 15+"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        <x-lang-input label="Label" :name="$lblKey"
                            :value="$settings[$lblKey] ?? ''"
                            :value_am="$settings[$lblKey.'_am'] ?? ''"
                            :value_ti="$settings[$lblKey.'_ti'] ?? ''"
                            placeholder_en="e.g. Years of Service" />
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Facility Stats --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-bar text-primary-500"></i> Facility Stats
                <span class="text-xs font-normal text-slate-400">(shown on the Facilities page)</span>
            </h3>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach([
                    [1, 'fas fa-bed',      '500+', 'Bed Capacity'],
                    [2, 'fas fa-user-md',  '150+', 'Specialist Doctors'],
                    [3, 'fas fa-flask',    '20+',  'Labs & Diagnostics'],
                    [4, 'fas fa-ambulance','24/7',  'Emergency Care'],
                ] as [$i, $defIcon, $defNum, $defLbl])
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <p class="text-xs font-bold text-slate-500 uppercase">Stat {{ $i }}</p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Icon (Font Awesome class)</label>
                        <input type="text" name="fstat{{ $i }}_icon"
                               value="{{ $settings['fstat'.$i.'_icon'] ?? $defIcon }}"
                               placeholder="{{ $defIcon }}"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Number / Value</label>
                        <input type="text" name="fstat{{ $i }}_num"
                               value="{{ $settings['fstat'.$i.'_num'] ?? $defNum }}"
                               placeholder="{{ $defNum }}"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Label</label>
                        <input type="text" name="fstat{{ $i }}_lbl"
                               value="{{ $settings['fstat'.$i.'_lbl'] ?? $defLbl }}"
                               placeholder="{{ $defLbl }}"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Team section --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-user-md text-blue-500"></i> Medical Team Section
            </h3>
            <div class="space-y-4">
                <x-lang-input label="Team Badge Text" name="about_team_badge"
                    :value="$settings['about_team_badge'] ?? 'Our Team'"
                    :value_am="$settings['about_team_badge_am'] ?? ''"
                    :value_ti="$settings['about_team_badge_ti'] ?? ''"
                    placeholder_en="Our Team" />
                <x-lang-input label="Team Section Heading" name="about_team_heading"
                    :value="$settings['about_team_heading'] ?? 'Meet Our Medical Team'"
                    :value_am="$settings['about_team_heading_am'] ?? ''"
                    :value_ti="$settings['about_team_heading_ti'] ?? ''"
                    placeholder_en="Meet Our Medical Team" />
            </div>
        </div>

        {{-- Mission & Vision page --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-bullseye text-blue-500"></i> Mission &amp; Vision Page (/about/mission)
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Mission Statement</label>
                    <textarea name="mission_statement" rows="3"
                              class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none"
                              placeholder="To provide accessible, affordable...">{{ $settings['mission_statement'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Mission Bullet Points
                        <span class="text-slate-400 font-normal">(separate with | pipe)</span>
                    </label>
                    <textarea name="mission_points" rows="3"
                              class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none font-mono"
                              placeholder="Point one|Point two|Point three">{{ $settings['mission_points'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Vision Statement</label>
                    <textarea name="vision_statement" rows="3"
                              class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none"
                              placeholder="To be the most trusted...">{{ $settings['vision_statement'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Vision Bullet Points
                        <span class="text-slate-400 font-normal">(separate with |)</span>
                    </label>
                    <textarea name="vision_points" rows="3"
                              class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none font-mono"
                              placeholder="Point one|Point two|Point three">{{ $settings['vision_points'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Core Values --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-star text-amber-500"></i> Core Values Section
            </h3>
            <x-lang-input label="Section Heading" name="about_values_heading"
                :value="$settings['about_values_heading'] ?? 'Our Core Values'"
                :value_am="$settings['about_values_heading_am'] ?? ''"
                :value_ti="$settings['about_values_heading_ti'] ?? ''"
                placeholder_en="Our Core Values" />
            <div class="grid sm:grid-cols-2 gap-5 mt-5">
                @foreach([
                    [1,'Compassion','fas fa-heart','text-red-500'],
                    [2,'Excellence','fas fa-medal','text-yellow-500'],
                    [3,'Integrity','fas fa-shield-alt','text-blue-500'],
                    [4,'Innovation','fas fa-lightbulb','text-green-500'],
                ] as [$i,$defTitle,$defIcon,$defColor])
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <p class="text-xs font-bold text-slate-500 uppercase flex items-center gap-2">
                        <span class="w-5 h-5 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-[10px] font-black">{{ $i }}</span>
                        Value {{ $i }}
                    </p>
                    <x-lang-input label="Title" :name="'value'.$i.'_title'"
                        :value="$settings['value'.$i.'_title'] ?? $defTitle"
                        :value_am="$settings['value'.$i.'_title_am'] ?? ''"
                        :value_ti="$settings['value'.$i.'_title_ti'] ?? ''"
                        placeholder_en="{{ $defTitle }}" />
                    <x-lang-input label="Description" :name="'value'.$i.'_desc'" type="textarea" :rows="2"
                        :value="$settings['value'.$i.'_desc'] ?? ''"
                        :value_am="$settings['value'.$i.'_desc_am'] ?? ''"
                        :value_ti="$settings['value'.$i.'_desc_ti'] ?? ''" />
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Icon class</label>
                            <input type="text" name="value{{ $i }}_icon"
                                   value="{{ $settings['value'.$i.'_icon'] ?? $defIcon }}"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Color class</label>
                            <input type="text" name="value{{ $i }}_color"
                                   value="{{ $settings['value'.$i.'_color'] ?? $defColor }}"
                                   class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Hospital Leadership --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-user-tie text-purple-500"></i> Hospital Leadership Page (/about/leadership)
            </h3>
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Director Full Name</label>
                    <input type="text" name="director_name" value="{{ $settings['director_name'] ?? '' }}"
                           placeholder="Dr. Semere Tesfay"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Director Title</label>
                    <input type="text" name="director_title" value="{{ $settings['director_title'] ?? '' }}"
                           placeholder="Medical Director & Founder"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Director Photo <span class="text-slate-400 font-normal">(optional)</span></label>
                    @if(!empty($settings['director_image']))
                    <div class="mb-3">
                        <img src="{{ $settings['director_image'] }}" class="w-20 h-20 rounded-2xl object-cover border border-slate-200" alt="Director photo">
                    </div>
                    @endif
                    <input type="file" name="director_image_file" accept="image/*"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                    <p class="text-xs text-slate-400 mb-2">Upload photo — OR paste URL below</p>
                    <input type="text" name="director_image" value="{{ $settings['director_image'] ?? '' }}"
                           placeholder="https://... or leave empty if uploading"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                           oninput="previewImg('dir_img_prev', this.value)">
                    <img id="dir_img_prev" src="{{ $settings['director_image'] ?? '' }}"
                         class="mt-2 w-20 h-20 rounded-2xl object-cover border border-slate-200 {{ empty($settings['director_image']) ? 'hidden' : '' }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Message  -  Paragraph 1</label>
                    <textarea name="director_message1" rows="4"
                              class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ $settings['director_message1'] ?? '' }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Message  -  Paragraph 2 <span class="text-slate-400 font-normal">(optional)</span></label>
                    <textarea name="director_message2" rows="3"
                              class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ $settings['director_message2'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         WHY CHOOSE US
    ══════════════════════════════════════════ --}}
    <div id="tab-why" class="tab-panel space-y-5" style="display:none;">
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-star text-blue-500"></i> Why Choose Us Section
            </h3>
            <div class="space-y-5 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Badge Text</label>
                    <input type="text" name="why_heading" value="{{ $settings['why_heading'] ?? 'Why Choose Us' }}"
                           placeholder="Why Choose Us"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <x-lang-input label="Section Heading" name="why_subheading"
                    :value="$settings['why_subheading'] ?? 'Our Commitment to Excellence'"
                    :value_am="$settings['why_subheading_am'] ?? ''"
                    :value_ti="$settings['why_subheading_ti'] ?? ''"
                    placeholder_en="Our Commitment to Excellence" />
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                @foreach([
                    [1,'Accredited Hospital','fas fa-award'],
                    [2,'Advanced Technology','fas fa-flask'],
                    [3,'Compassionate Care', 'fas fa-hands-helping'],
                    [4,'Safe & Secure',       'fas fa-shield-alt'],
                ] as [$i,$defTitle,$defIcon])
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <p class="text-xs font-bold text-slate-500 uppercase flex items-center gap-2">
                        <span class="w-5 h-5 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-[10px] font-black">{{ $i }}</span>
                        Card {{ $i }}
                    </p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Icon class</label>
                        <input type="text" name="why{{ $i }}_icon"
                               value="{{ $settings['why'.$i.'_icon'] ?? $defIcon }}"
                               placeholder="{{ $defIcon }}"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <x-lang-input label="Title" :name="'why'.$i.'_title'"
                        :value="$settings['why'.$i.'_title'] ?? $defTitle"
                        :value_am="$settings['why'.$i.'_title_am'] ?? ''"
                        :value_ti="$settings['why'.$i.'_title_ti'] ?? ''"
                        placeholder_en="{{ $defTitle }}" />
                    <x-lang-input label="Description" :name="'why'.$i.'_desc'" type="textarea" :rows="2"
                        :value="$settings['why'.$i.'_desc'] ?? ''"
                        :value_am="$settings['why'.$i.'_desc_am'] ?? ''"
                        :value_ti="$settings['why'.$i.'_desc_ti'] ?? ''" />
                </div>
                @endforeach
            </div>
        </div>

        {{-- Why Join Us (About page) --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-users text-green-500"></i> Why Join Us Section
                <span class="text-xs font-normal text-slate-400">(shown on the About page)</span>
            </h3>
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Section Heading</label>
                    <input type="text" name="join_heading"
                           value="{{ $settings['join_heading'] ?? '' }}"
                           placeholder="Why Join Semere Primary Hospital?"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Sub-heading</label>
                    <input type="text" name="join_subheading"
                           value="{{ $settings['join_subheading'] ?? '' }}"
                           placeholder="Be part of a team dedicated to serving our community with professionalism and care."
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
                @foreach([
                    [1,'Serve Your Community',    '🤝'],
                    [2,'Grow Professionally',     '📚'],
                    [3,'Collaborative Team',      '👥'],
                    [4,'Stable Employment',       '🏥'],
                    [5,'Fair Working Conditions', '⚖️'],
                    [6,'Your Work is Valued',     '🏅'],
                ] as [$i,$defTitle,$defIcon])
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <p class="text-xs font-bold text-slate-500 uppercase flex items-center gap-2">
                        <span class="w-5 h-5 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-[10px] font-black">{{ $i }}</span>
                        Card {{ $i }}
                    </p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Icon (emoji)</label>
                        <input type="text" name="join{{ $i }}_icon"
                               value="{{ $settings['join'.$i.'_icon'] ?? $defIcon }}"
                               placeholder="{{ $defIcon }}"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Title</label>
                        <input type="text" name="join{{ $i }}_title"
                               value="{{ $settings['join'.$i.'_title'] ?? $defTitle }}"
                               placeholder="{{ $defTitle }}"
                               class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
                        <textarea name="join{{ $i }}_desc" rows="2"
                                  placeholder="Description..."
                                  class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ $settings['join'.$i.'_desc'] ?? '' }}</textarea>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         APPOINTMENT
    ══════════════════════════════════════════ --}}
    <div id="tab-appt" class="tab-panel space-y-5" style="display:none;">
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <i class="fas fa-calendar-check text-amber-500"></i> Appointment Section
            </h3>
            <div class="space-y-4">
                <x-lang-input label="Section Heading" name="appt_heading"
                    :value="$settings['appt_heading'] ?? 'Book an Appointment'"
                    :value_am="$settings['appt_heading_am'] ?? ''"
                    :value_ti="$settings['appt_heading_ti'] ?? ''"
                    placeholder_en="Book an Appointment" />
                <x-lang-input label="Sub-heading" name="appt_subheading"
                    :value="$settings['appt_subheading'] ?? ''"
                    :value_am="$settings['appt_subheading_am'] ?? ''"
                    :value_ti="$settings['appt_subheading_ti'] ?? ''"
                    placeholder_en="Fill in the form and we will confirm your appointment." />
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         NAVIGATION
    ══════════════════════════════════════════ --}}
    <div id="tab-navigation" class="tab-panel space-y-5" style="display:none;">

        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                <i class="fas fa-bars text-blue-500"></i> Main Navigation  -  Show / Hide Items
            </h3>
            <p class="text-xs text-slate-500 mb-5">Toggle which top-level items appear in the navbar.</p>
            <div class="space-y-3">
                @foreach([
                    ['nav_show_about',        'fas fa-hospital-alt',   'About Us',         'The About Us link/dropdown'],
                    ['nav_show_services',     'fas fa-stethoscope',    'Services',         'Direct link to /services'],
                    ['nav_show_departments',  'fas fa-building',       'Departments',      'Direct link to /departments'],
                    ['nav_show_doctors',      'fas fa-user-md',        'Our Doctors',      'Direct link to /doctors'],
                    ['nav_show_patient_guide','fas fa-book-medical',   'Patient Guide',    'Patient Guide dropdown'],
                    ['nav_show_news',         'fas fa-newspaper',      'News & Events',    'News & Events dropdown'],
                    ['nav_show_contact',      'fas fa-envelope',       'Contact Us',       'Direct link to /contact'],
                    ['nav_show_book_btn',     'fas fa-calendar-check', 'Book Appointment', 'Blue CTA button'],
                ] as [$key,$icon,$label,$desc])
                <label class="flex items-center gap-4 p-3.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-colors">
                    <input type="hidden" name="{{ $key }}" value="0">
                    <input type="checkbox" name="{{ $key }}" value="1"
                           @checked(($settings[$key] ?? '1') === '1')
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="{{ $icon }} text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-slate-800 text-sm">{{ $label }}</div>
                        <div class="text-xs text-slate-400">{{ $desc }}</div>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full flex-shrink-0
                                 {{ ($settings[$key] ?? '1') === '1' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ ($settings[$key] ?? '1') === '1' ? 'Visible' : 'Hidden' }}
                    </span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                <i class="fas fa-hospital-alt text-purple-500"></i> About Us Dropdown Sub-items
            </h3>
            <p class="text-xs text-slate-500 mb-5">If all are off, About Us becomes a plain link.</p>
            <div class="space-y-3">
                @foreach([
                    ['nav_about_show_overview',   'fas fa-hospital-alt','Hospital Overview',   '/about'],
                    ['nav_about_show_mission',    'fas fa-bullseye',    'Mission & Vision',    '/about/mission'],
                    ['nav_about_show_leadership', 'fas fa-user-tie',    'Hospital Leadership', '/about/leadership'],
                    ['nav_about_show_facilities', 'fas fa-building',    'Facilities',          '/facilities'],
                    ['nav_about_show_careers',    'fas fa-briefcase',   'Careers',             '/about/careers'],
                ] as [$key,$icon,$label,$desc])
                <label class="flex items-center gap-4 p-3.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-purple-50 hover:border-purple-200 transition-colors">
                    <input type="hidden" name="{{ $key }}" value="0">
                    <input type="checkbox" name="{{ $key }}" value="1"
                           @checked(($settings[$key] ?? '1') === '1')
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="{{ $icon }} text-purple-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-slate-800 text-sm">{{ $label }}</div>
                        <div class="text-xs text-slate-400">{{ $desc }}</div>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full flex-shrink-0
                                 {{ ($settings[$key] ?? '1') === '1' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ ($settings[$key] ?? '1') === '1' ? 'Visible' : 'Hidden' }}
                    </span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                <i class="fas fa-book-medical text-green-500"></i> Patient Guide Dropdown Sub-items
            </h3>
            <p class="text-xs text-slate-500 mb-5">If all are off, Patient Guide is hidden.</p>
            <div class="space-y-3">
                @foreach([
                    ['nav_pg_show_health_tips', 'fas fa-heartbeat',      'Health Tips',               '/health-tips'],
                    ['nav_pg_show_patient_info','fas fa-info-circle',    'Patient Information',       '/patient-info'],
                    ['nav_pg_show_faq',         'fas fa-question-circle','Frequently Asked Questions','/faq'],
                    ['nav_pg_show_visiting',    'fas fa-clock',          'Visiting Hours',            '/visiting-hours'],
                    ['nav_pg_show_rights',      'fas fa-shield-alt',     'Patient Rights',            '/patient-rights'],
                ] as [$key,$icon,$label,$desc])
                <label class="flex items-center gap-4 p-3.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-green-50 hover:border-green-200 transition-colors">
                    <input type="hidden" name="{{ $key }}" value="0">
                    <input type="checkbox" name="{{ $key }}" value="1"
                           @checked(($settings[$key] ?? '1') === '1')
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="{{ $icon }} text-green-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-slate-800 text-sm">{{ $label }}</div>
                        <div class="text-xs text-slate-400">{{ $desc }}</div>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full flex-shrink-0
                                 {{ ($settings[$key] ?? '1') === '1' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ ($settings[$key] ?? '1') === '1' ? 'Visible' : 'Hidden' }}
                    </span>
                </label>
                @endforeach
            </div>

        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                <i class="fas fa-newspaper text-blue-500"></i> News &amp; Events Dropdown Sub-items
            </h3>
            <p class="text-xs text-slate-500 mb-5">If all are off, News &amp; Events shows as a plain link.</p>
            <div class="space-y-3">
                @foreach([
                    ['nav_news_show_all',          'fas fa-newspaper',  'All News listing',  '/news — full list page'],
                    ['nav_news_show_events',        'fas fa-calendar',   'Upcoming Events',   '/news/category/event'],
                    ['nav_news_show_announcements', 'fas fa-bullhorn',   'Announcements',     '/news/category/announcement'],
                    ['nav_news_show_health_tips',   'fas fa-heartbeat',  'Health Articles',   '/news/category/health-tip'],
                    ['nav_news_show_press',         'fas fa-file-alt',   'Press Releases',    '/news/category/press'],
                ] as [$key,$icon,$label,$desc])
                <label class="flex items-center gap-4 p-3.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-colors">
                    <input type="hidden" name="{{ $key }}" value="0">
                    <input type="checkbox" name="{{ $key }}" value="1"
                           @checked(($settings[$key] ?? '1') === '1')
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="{{ $icon }} text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-slate-800 text-sm">{{ $label }}</div>
                        <div class="text-xs text-slate-400">{{ $desc }}</div>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full flex-shrink-0 {{ ($settings[$key] ?? '1') === '1' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ ($settings[$key] ?? '1') === '1' ? 'Visible' : 'Hidden' }}
                    </span>
                </label>
                @endforeach
            </div>
        </div>

        </div>

    </div>

    {{-- ══════════════════════════════════════════
         SOCIAL MEDIA
    ══════════════════════════════════════════ --}}
    <div id="tab-social" class="tab-panel space-y-5" style="display:none;">
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <i class="fab fa-facebook text-blue-600"></i> Social Media Links
            </h3>
            <div class="space-y-4">
                @foreach([
                    ['site_facebook',  'fab fa-facebook',       'text-blue-600',  'bg-blue-50',   'Facebook Page URL'],
                    ['site_instagram', 'fab fa-instagram',      'text-pink-600',  'bg-pink-50',   'Instagram Profile URL'],
                    ['site_twitter',   'fab fa-twitter',        'text-sky-500',   'bg-sky-50',    'Twitter / X Profile URL'],
                    ['site_whatsapp',  'fab fa-whatsapp',       'text-green-600', 'bg-green-50',  'WhatsApp Number (with country code, e.g. +251912345678)'],
                    ['site_telegram',  'fab fa-telegram-plane', 'text-sky-400',   'bg-sky-50',    'Telegram Username or Channel (e.g. @semereHospital)'],
                ] as [$key,$icon,$icol,$ibg,$label])
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ $label }}</label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 {{ $ibg }} rounded-lg flex items-center justify-center">
                            <i class="{{ $icon }} {{ $icol }} text-sm"></i>
                        </div>
                        <input type="url" name="{{ $key }}" value="{{ $settings[$key] ?? '' }}"
                               placeholder="https://..."
                               class="w-full border border-slate-200 rounded-xl pl-14 pr-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Sticky Save Button ── --}}
    <div class="sticky bottom-0 bg-slate-100 border-t border-slate-200 -mx-5 px-5 py-4 mt-6 flex justify-between items-center">
        <p class="text-xs text-slate-400">Changes apply to the entire website immediately after saving.</p>
        <button type="submit" class="btn btn-primary btn-lg shadow-lg">
            <i class="fas fa-save"></i> Save All Settings
        </button>
    </div>

</form>
@endsection

@push('scripts')
<script>
function switchTab(tab) {
    // Use style.display directly — avoids any Tailwind class conflicts
    document.querySelectorAll('.tab-panel').forEach(function(p) {
        p.style.display = 'none';
    });
    document.querySelectorAll('.tab-btn').forEach(function(b) {
        b.style.background = '';
        b.style.color = '';
        b.classList.remove('bg-blue-600','text-white','shadow-sm');
        b.classList.add('bg-white','text-slate-600','border','border-slate-200');
    });
    var panel = document.getElementById('tab-' + tab);
    if (panel) panel.style.display = 'block';
    var btn = document.getElementById('tab-btn-' + tab);
    if (btn) {
        btn.classList.remove('bg-white','text-slate-600','border','border-slate-200');
        btn.classList.add('bg-blue-600','text-white','shadow-sm');
    }
    // Store active tab in URL hash
    window.location.hash = tab;
}

// Initialize: show tab from hash or default to general
document.addEventListener('DOMContentLoaded', function() {
    var hash = window.location.hash.replace('#','');
    var valid = ['general','hero','about','why','appt','navigation','social'];
    switchTab(valid.includes(hash) ? hash : 'general');
});

function previewImg(id, url) {
    var el = document.getElementById(id);
    if (!el) return;
    if (url && url.startsWith('http')) {
        el.src = url;
        el.classList.remove('hidden');
    } else {
        el.classList.add('hidden');
    }
}

function updateTitlePreview(sep) {
    var el = document.getElementById('titleSepPreview');
    if (el) el.textContent = sep || ' - ';
}
function setTitleSep(sep) {
    var input = document.querySelector('input[name="site_title_separator"]');
    if (input) { input.value = sep; updateTitlePreview(sep); }
}

function selectHeroStyle(style) {
    document.querySelectorAll('input[name="hero_style"]').forEach(function(r) {
        r.checked = (r.value === style);
    });
    ['circles','slider','split'].forEach(function(s) {
        var opt   = document.getElementById('style-opt-' + s);
        var check = document.getElementById('check-' + s);
        if (!opt) return;
        if (s === style) {
            opt.classList.add('border-blue-600','bg-blue-50');
            opt.classList.remove('border-slate-200');
            if (check) { check.classList.remove('hidden'); check.classList.add('flex'); }
        } else {
            opt.classList.remove('border-blue-600','bg-blue-50');
            opt.classList.add('border-slate-200');
            if (check) { check.classList.add('hidden'); check.classList.remove('flex'); }
        }
    });
    // Show/hide image panels
    var circlesPanel = document.getElementById('panel-circles');
    var sliderPanel  = document.getElementById('panel-slider');
    if (circlesPanel) circlesPanel.classList.toggle('hidden', style !== 'circles');
    if (sliderPanel)  sliderPanel.classList.toggle('hidden',  style === 'circles');
}
</script>
@endpush

