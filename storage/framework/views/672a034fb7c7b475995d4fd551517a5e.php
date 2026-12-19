<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', ($settings['site_name'] ?? 'Semere Primary Hospital') . ($settings['site_title_separator'] ?? ' - ') . ($settings['site_tagline'] ?? 'Quality Care, Healthy Community')); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_desc', $settings['site_tagline'] ?? ''); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:  { DEFAULT: '#1a56db', 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#1a56db', 700: '#1e40af' },
                        hospital: { light: '#e8f4fd', dark: '#0d2137' }
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        html { scroll-behavior: smooth; }
        .hero-gradient { background: linear-gradient(135deg, #e8f4fd 0%, #dbeafe 50%, #eff6ff 100%); }
        .card-hover { transition: all .3s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(26,86,219,.12); }

        /* ── Nav base link ── */
        .nav-link { position: relative; white-space: nowrap; }
        .nav-link::after {
            content:''; position:absolute; bottom:-2px; left:50%;
            transform:translateX(-50%);
            width:0; height:2px; background:#1a56db;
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
            width:0; height:2px; background:#1a56db;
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
        .nav-dd-item:hover { background:#eff6ff; color:#1a56db; }
        .nav-dd-item .dd-icon {
            width:28px; height:28px; border-radius:7px;
            background:#eff6ff; color:#1a56db;
            display:flex; align-items:center; justify-content:center;
            font-size:.7rem; flex-shrink:0; transition: background .15s;
        }
        .nav-dd-item:hover .dd-icon { background:#dbeafe; }
        .nav-dd-divider { height:1px; background:#f3f4f6; margin:4px 6px; }

        /* ── CTA button ── */
        .btn-primary { background: linear-gradient(135deg,#1a56db,#1e40af); transition: all .3s; }
        .btn-primary:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(26,86,219,.4); }

        /* nav vertical separator */
        .nav-sep { width:1px; height:22px; background:#e5e7eb; flex-shrink:0; margin:0 4px; }

        /* ── Misc ── */
        .section-badge { background:rgba(26,86,219,.1); color:#1a56db; display:inline-flex; align-items:center; gap:6px; padding:6px 16px; border-radius:50px; font-size:.8rem; font-weight:600; letter-spacing:.05em; text-transform:uppercase; }
        .star { color:#f59e0b; }
        [x-cloak] { display: none !important; }
        body { overflow-x: hidden; }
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
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="font-sans bg-white text-gray-800">


<div class="bg-gray-900 text-gray-300 text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-y-1 gap-x-3">
        
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
            <a href="tel:<?php echo e($settings['site_phone'] ?? ''); ?>" class="flex items-center gap-1.5 hover:text-white transition">
                <i class="fas fa-phone text-primary-600 text-xs"></i>
                <span class="hidden sm:inline"><?php echo e($settings['site_phone'] ?? ''); ?></span>
                <span class="sm:hidden"><?php echo e(__('site.call')); ?></span>
            </a>
            <a href="mailto:<?php echo e($settings['site_email'] ?? ''); ?>" class="hidden sm:flex items-center gap-1.5 hover:text-white transition">
                <i class="fas fa-envelope text-primary-600 text-xs"></i>
                <?php echo e($settings['site_email'] ?? ''); ?>

            </a>
            <span class="hidden md:flex items-center gap-1.5">
                <i class="fas fa-clock text-primary-600 text-xs"></i>
                <?php echo e($settings['site_hours'] ?? ''); ?>

            </span>
        </div>

        
        <div class="flex items-center gap-1">
            <?php $currentLocale = app()->getLocale(); ?>

            <a href="<?php echo e(route('lang.switch', 'en')); ?>"
               class="px-2 py-0.5 rounded font-semibold transition
                      <?php echo e($currentLocale === 'en' ? 'bg-primary-600 text-white' : 'hover:text-white text-gray-400'); ?>">
                EN
            </a>
            <span class="text-gray-600">|</span>
            <a href="<?php echo e(route('lang.switch', 'am')); ?>"
               class="px-2 py-0.5 rounded font-semibold transition
                      <?php echo e($currentLocale === 'am' ? 'bg-primary-600 text-white' : 'hover:text-white text-gray-400'); ?>">
                አማ
            </a>
            <span class="text-gray-600">|</span>
            <a href="<?php echo e(route('lang.switch', 'ti')); ?>"
               class="px-2 py-0.5 rounded font-semibold transition
                      <?php echo e($currentLocale === 'ti' ? 'bg-primary-600 text-white' : 'hover:text-white text-gray-400'); ?>">
                ትግ
            </a>

            <?php if(auth()->guard()->check()): ?>
            <span class="text-gray-600 ml-1">|</span>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="ml-1 hover:text-white transition">
                <i class="fas fa-user-shield"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>


<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-[0_2px_16px_rgba(0,0,0,0.06)]" role="navigation" aria-label="Main navigation">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 xl:px-8">
        <div class="flex items-center justify-between h-16 md:h-[70px]">

            
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5 flex-shrink-0 group" aria-label="Semere Primary Hospital">
                <div class="relative">
                    <img src="<?php echo e(asset('images/semere_logo.png')); ?>"
                         alt="Semere Primary Hospital"
                         class="w-10 h-10 object-contain rounded-xl shadow-sm group-hover:shadow-md transition-shadow">
                </div>
                <div class="leading-tight">
                    <div class="font-bold text-gray-900 text-sm md:text-[15px] leading-snug"><?php echo e($settings['site_name'] ?? 'Semere Primary Hospital'); ?></div>
                    <div class="text-[11px] text-primary-600 font-medium hidden sm:block"><?php echo e(__('site.site_tagline')); ?></div>
                </div>
            </a>

            
            <div class="hidden lg:flex items-center" role="menubar">

                <div class="nav-sep mr-3"></div>

                <?php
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
                ?>

                
                <?php if($navAbout): ?>
                    <?php if($anyAboutItem): ?>
                    <div class="nav-dropdown">
                        <button class="nav-dd-trigger px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('about*')): ?> text-primary-600 <?php endif; ?>">
                            <?php echo e(__('site.nav_about')); ?>

                            <i class="fas fa-chevron-down text-[10px] dd-chev opacity-50"></i>
                        </button>
                        <div class="nav-dd-panel" style="min-width:210px;">
                            <?php if($showOverview): ?>   <a href="<?php echo e(route('about')); ?>"            class="nav-dd-item"><span class="dd-icon"><i class="fas fa-hospital-alt"></i></span>Hospital Overview</a><?php endif; ?>
                            <?php if($showMission): ?>    <a href="<?php echo e(route('about.mission')); ?>"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-bullseye"></i></span>Mission &amp; Vision</a><?php endif; ?>
                            <?php if($showLeadership): ?> <a href="<?php echo e(route('about.leadership')); ?>" class="nav-dd-item"><span class="dd-icon"><i class="fas fa-user-tie"></i></span>Hospital Leadership</a><?php endif; ?>
                            <?php if($showFacilities): ?> <a href="<?php echo e(route('facilities')); ?>"       class="nav-dd-item"><span class="dd-icon"><i class="fas fa-building"></i></span>Facilities</a><?php endif; ?>
                            <?php if($showCareers): ?>    <a href="<?php echo e(route('about.careers')); ?>"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-briefcase"></i></span>Careers</a><?php endif; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="<?php echo e(route('about')); ?>" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('about')): ?> text-primary-600 active <?php endif; ?>"><?php echo e(__('site.nav_about')); ?></a>
                    <?php endif; ?>
                <?php endif; ?>

                
                <?php if($navServices): ?>
                <a href="<?php echo e(route('services')); ?>" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('services')): ?> text-primary-600 active <?php endif; ?>"><?php echo e(__('site.nav_services')); ?></a>
                <?php endif; ?>

                
                <?php if($navDepts): ?>
                <a href="<?php echo e(route('departments')); ?>" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('departments')): ?> text-primary-600 active <?php endif; ?>"><?php echo e(__('site.nav_departments')); ?></a>
                <?php endif; ?>

                
                <?php if($navDoctors): ?>
                <a href="<?php echo e(route('doctors')); ?>" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('doctors')): ?> text-primary-600 active <?php endif; ?>"><?php echo e(__('site.nav_doctors')); ?></a>
                <?php endif; ?>

                
                <?php if($navGuide): ?>
                    <?php if($anyPgItem): ?>
                    <div class="nav-dropdown">
                        <button class="nav-dd-trigger px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors">
                            Patient Guide
                            <i class="fas fa-chevron-down text-[10px] dd-chev opacity-50"></i>
                        </button>
                        <div class="nav-dd-panel" style="min-width:240px;">
                            <?php if($pgHealthTips): ?>  <a href="<?php echo e(route('health.tips')); ?>"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-heartbeat"></i></span>Health Tips</a><?php endif; ?>
                            <?php if($pgPatientInfo): ?> <a href="<?php echo e(route('patient.info')); ?>"   class="nav-dd-item"><span class="dd-icon"><i class="fas fa-info-circle"></i></span>Patient Information</a><?php endif; ?>
                            <?php if($pgFaq): ?>         <a href="<?php echo e(route('faq')); ?>"             class="nav-dd-item"><span class="dd-icon"><i class="fas fa-question-circle"></i></span>Frequently Asked Questions</a><?php endif; ?>
                            <?php if($pgVisiting): ?>    <a href="<?php echo e(route('visiting.hours')); ?>" class="nav-dd-item"><span class="dd-icon"><i class="fas fa-clock"></i></span>Visiting Hours</a><?php endif; ?>
                            <?php if($pgRights): ?>      <a href="<?php echo e(route('patient.rights')); ?>" class="nav-dd-item"><span class="dd-icon"><i class="fas fa-shield-alt"></i></span>Patient Rights</a><?php endif; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="<?php echo e(route('patient.info')); ?>" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors">Patient Guide</a>
                    <?php endif; ?>
                <?php endif; ?>

                
                <?php if(($settings['nav_show_news'] ?? '1') === '1'): ?>
                <?php
                    $newsShowAll      = ($settings['nav_news_show_all']           ?? '1') === '1';
                    $newsShowEvents   = ($settings['nav_news_show_events']        ?? '1') === '1';
                    $newsShowAnnounce = ($settings['nav_news_show_announcements'] ?? '1') === '1';
                    $newsShowTips     = ($settings['nav_news_show_health_tips']   ?? '1') === '1';
                    $newsShowPress    = ($settings['nav_news_show_press']         ?? '1') === '1';
                    $anyNewsItem      = $newsShowEvents || $newsShowAnnounce || $newsShowTips || $newsShowPress;
                ?>
                <?php if($anyNewsItem): ?>
                <div class="nav-dropdown">
                    <button class="nav-dd-trigger px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('news*')): ?> text-primary-600 <?php endif; ?>">
                        News &amp; Events <i class="fas fa-chevron-down text-[10px] dd-chev opacity-50"></i>
                    </button>
                    <div class="nav-dd-panel" style="min-width:220px;">
                        <?php if($newsShowAll): ?>     <a href="<?php echo e(route('news')); ?>"                          class="nav-dd-item"><span class="dd-icon"><i class="fas fa-newspaper"></i></span>All News &amp; Events</a><div class="nav-dd-divider"></div><?php endif; ?>
                        <?php if($newsShowEvents): ?>  <a href="<?php echo e(route('news.category','event')); ?>"         class="nav-dd-item"><span class="dd-icon"><i class="fas fa-calendar"></i></span>Upcoming Events</a><?php endif; ?>
                        <?php if($newsShowAnnounce): ?><a href="<?php echo e(route('news.category','announcement')); ?>"  class="nav-dd-item"><span class="dd-icon"><i class="fas fa-bullhorn"></i></span>Announcements</a><?php endif; ?>
                        <?php if($newsShowTips): ?>    <a href="<?php echo e(route('news.category','health-tip')); ?>"    class="nav-dd-item"><span class="dd-icon"><i class="fas fa-heartbeat"></i></span>Health Articles</a><?php endif; ?>
                        <?php if($newsShowPress): ?>   <a href="<?php echo e(route('news.category','press')); ?>"         class="nav-dd-item"><span class="dd-icon"><i class="fas fa-file-alt"></i></span>Press Releases</a><?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?php echo e(route('news')); ?>" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('news*')): ?> text-primary-600 active <?php endif; ?>">News &amp; Events</a>
                <?php endif; ?>
                <?php endif; ?>

                <?php if($navContact): ?>
                <a href="<?php echo e(route('contact')); ?>" class="nav-link px-3 py-1.5 text-[13px] font-medium text-gray-600 hover:text-primary-600 rounded-lg hover:bg-blue-50/60 transition-colors <?php if(request()->routeIs('contact')): ?> text-primary-600 active <?php endif; ?>"><?php echo e(__('site.nav_contact')); ?></a>
                <?php endif; ?>

            </div>

            
            <div class="flex items-center gap-2.5">
                <?php if($navBookBtn): ?>
                <a href="<?php echo e(route('appointment')); ?>"
                   class="btn-primary text-white rounded-xl font-semibold text-[13px] hidden lg:flex items-center gap-2 px-4 py-2.5 whitespace-nowrap shadow-sm">
                    <i class="fas fa-calendar-check text-xs"></i>
                    <?php echo e(__('site.nav_book_appointment')); ?>

                </a>
                <?php endif; ?>
                <button id="mobileMenuBtn"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-600 hover:text-primary-600 hover:bg-blue-50 transition-colors border border-gray-200"
                        aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
                    <i class="fas fa-bars text-base" id="hamburgerIcon"></i>
                </button>
            </div>

        </div>

        
        <div id="mobileMenu" class="hidden lg:hidden">
            <div class="border-t border-gray-100 py-3 space-y-0.5">

                
                <?php if($navAbout): ?>
                <?php if($anyAboutItem): ?>
                <div>
                    <button class="mobile-acc-btn w-full flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors <?php if(request()->routeIs('about*')): ?> bg-blue-50 text-primary-600 <?php endif; ?>"
                            data-target="mob-about">
                        <span class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-hospital-alt text-xs text-primary-500"></i></span>
                            <?php echo e(__('site.nav_about')); ?>

                        </span>
                        <i class="fas fa-chevron-down text-xs acc-chevron text-gray-400"></i>
                    </button>
                    <div id="mob-about" class="mobile-acc-content">
                        <div class="pl-14 pr-4 py-1 space-y-0.5">
                            <?php if($showOverview): ?>   <a href="<?php echo e(route('about')); ?>"            class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-hospital-alt mr-2 text-primary-300 text-xs"></i>Hospital Overview</a><?php endif; ?>
                            <?php if($showMission): ?>    <a href="<?php echo e(route('about.mission')); ?>"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-bullseye mr-2 text-primary-300 text-xs"></i>Mission &amp; Vision</a><?php endif; ?>
                            <?php if($showLeadership): ?> <a href="<?php echo e(route('about.leadership')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-user-tie mr-2 text-primary-300 text-xs"></i>Hospital Leadership</a><?php endif; ?>
                            <?php if($showFacilities): ?> <a href="<?php echo e(route('facilities')); ?>"       class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-building mr-2 text-primary-300 text-xs"></i>Facilities</a><?php endif; ?>
                            <?php if($showCareers): ?>    <a href="<?php echo e(route('about.careers')); ?>"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-briefcase mr-2 text-primary-300 text-xs"></i>Careers</a><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?php echo e(route('about')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors <?php if(request()->routeIs('about')): ?> bg-blue-50 text-primary-600 <?php endif; ?>">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-hospital-alt text-xs text-primary-500"></i></span><?php echo e(__('site.nav_about')); ?>

                </a>
                <?php endif; ?>
                <?php endif; ?>

                
                <?php if($navServices): ?>
                <a href="<?php echo e(route('services')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors <?php if(request()->routeIs('services')): ?> bg-blue-50 text-primary-600 <?php endif; ?>">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-stethoscope text-xs text-primary-500"></i></span><?php echo e(__('site.nav_services')); ?>

                </a>
                <?php endif; ?>

                
                <?php if($navDepts): ?>
                <a href="<?php echo e(route('departments')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors <?php if(request()->routeIs('departments')): ?> bg-blue-50 text-primary-600 <?php endif; ?>">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-building text-xs text-primary-500"></i></span><?php echo e(__('site.nav_departments')); ?>

                </a>
                <?php endif; ?>

                
                <?php if($navDoctors): ?>
                <a href="<?php echo e(route('doctors')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors <?php if(request()->routeIs('doctors')): ?> bg-blue-50 text-primary-600 <?php endif; ?>">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-user-md text-xs text-primary-500"></i></span><?php echo e(__('site.nav_doctors')); ?>

                </a>
                <?php endif; ?>

                
                <?php if($navGuide && $anyPgItem): ?>
                <div>
                    <button class="mobile-acc-btn w-full flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors"
                            data-target="mob-guide">
                        <span class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-book-medical text-xs text-primary-500"></i></span>
                            Patient Guide
                        </span>
                        <i class="fas fa-chevron-down text-xs acc-chevron text-gray-400"></i>
                    </button>
                    <div id="mob-guide" class="mobile-acc-content">
                        <div class="pl-14 pr-4 py-1 space-y-0.5">
                            <?php if($pgHealthTips): ?>  <a href="<?php echo e(route('health.tips')); ?>"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-heartbeat mr-2 text-primary-300 text-xs"></i>Health Tips</a><?php endif; ?>
                            <?php if($pgPatientInfo): ?> <a href="<?php echo e(route('patient.info')); ?>"   class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-info-circle mr-2 text-primary-300 text-xs"></i>Patient Information</a><?php endif; ?>
                            <?php if($pgFaq): ?>         <a href="<?php echo e(route('faq')); ?>"             class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-question-circle mr-2 text-primary-300 text-xs"></i>FAQ</a><?php endif; ?>
                            <?php if($pgVisiting): ?>    <a href="<?php echo e(route('visiting.hours')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-clock mr-2 text-primary-300 text-xs"></i>Visiting Hours</a><?php endif; ?>
                            <?php if($pgRights): ?>      <a href="<?php echo e(route('patient.rights')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-shield-alt mr-2 text-primary-300 text-xs"></i>Patient Rights</a><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                
                <?php if(($settings['nav_show_news'] ?? '1') === '1'): ?>
                <div>
                    <button class="mobile-acc-btn w-full flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors <?php if(request()->routeIs('news*')): ?> bg-blue-50 text-primary-600 <?php endif; ?>"
                            data-target="mob-news">
                        <span class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-newspaper text-xs text-primary-500"></i></span>
                            News &amp; Events
                        </span>
                        <i class="fas fa-chevron-down text-xs acc-chevron text-gray-400"></i>
                    </button>
                    <div id="mob-news" class="mobile-acc-content">
                        <div class="pl-14 pr-4 py-1 space-y-0.5">
                            <a href="<?php echo e(route('news')); ?>"                          class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-newspaper mr-2 text-primary-300 text-xs"></i>All News</a>
                            <a href="<?php echo e(route('news.category','event')); ?>"         class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-calendar mr-2 text-primary-300 text-xs"></i>Upcoming Events</a>
                            <a href="<?php echo e(route('news.category','announcement')); ?>"  class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-bullhorn mr-2 text-primary-300 text-xs"></i>Announcements</a>
                            <a href="<?php echo e(route('news.category','health-tip')); ?>"    class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-heartbeat mr-2 text-primary-300 text-xs"></i>Health Articles</a>
                            <a href="<?php echo e(route('news.category','press')); ?>"         class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-file-alt mr-2 text-primary-300 text-xs"></i>Press Releases</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                
                <?php if($navContact): ?>
                <a href="<?php echo e(route('contact')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-primary-600 transition-colors <?php if(request()->routeIs('contact')): ?> bg-blue-50 text-primary-600 <?php endif; ?>">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-envelope text-xs text-primary-500"></i></span><?php echo e(__('site.nav_contact')); ?>

                </a>
                <?php endif; ?>

                
                <?php if($navBookBtn): ?>
                <div class="pt-2 pb-1 px-1">
                    <a href="<?php echo e(route('appointment')); ?>" class="btn-primary text-white flex items-center justify-center gap-2 py-3 rounded-xl font-semibold text-sm shadow-sm">
                        <i class="fas fa-calendar-check"></i> <?php echo e(__('site.nav_book_appointment')); ?>

                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</nav>


<?php echo $__env->yieldContent('content'); ?>


<footer class="bg-gray-900 text-gray-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 pb-12 border-b border-gray-700">
            
            <div class="col-span-2 lg:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <img src="<?php echo e(asset('images/semere_logo.png')); ?>"
                         alt="Semere Primary Hospital Logo"
                         class="w-10 h-10 object-contain rounded-xl">
                    <div>
                        <div class="font-bold text-white"><?php echo e($settings['site_name'] ?? 'Semere Primary Hospital'); ?></div>
                        <div class="text-xs text-gray-400">Quality Care, Healthy Community</div>
                    </div>
                </div>
                <p class="text-sm leading-relaxed mb-5"><?php echo e($settings['site_tagline'] ?? 'Your Health, Our Priority'); ?></p>
                <div class="flex gap-3">
                    <a href="<?php echo e($settings['site_facebook'] ?? '#'); ?>" class="w-9 h-9 bg-gray-700 hover:bg-primary-600 rounded-lg flex items-center justify-center transition"><i class="fab fa-facebook-f text-sm"></i></a>
                    <a href="<?php echo e($settings['site_instagram'] ?? '#'); ?>" class="w-9 h-9 bg-gray-700 hover:bg-primary-600 rounded-lg flex items-center justify-center transition"><i class="fab fa-instagram text-sm"></i></a>
                    <a href="<?php echo e($settings['site_twitter'] ?? '#'); ?>" class="w-9 h-9 bg-gray-700 hover:bg-primary-600 rounded-lg flex items-center justify-center transition"><i class="fab fa-twitter text-sm"></i></a>
                </div>
            </div>

            
            <div>
                <h4 class="font-semibold text-white mb-4">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('home')); ?>"             class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Home</a></li>
                    <li><a href="<?php echo e(route('about')); ?>"            class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>About Us</a></li>
                    <li><a href="<?php echo e(route('about.mission')); ?>"    class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Mission &amp; Vision</a></li>
                    <li><a href="<?php echo e(route('about.leadership')); ?>" class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Leadership</a></li>
                    <li><a href="<?php echo e(route('services')); ?>"         class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Services</a></li>
                    <li><a href="<?php echo e(route('doctors')); ?>"          class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Our Doctors</a></li>
                    <li><a href="<?php echo e(route('facilities')); ?>"       class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Departments</a></li>
                    <li><a href="<?php echo e(route('about.careers')); ?>"   class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Careers</a></li>
                </ul>
            </div>

            
            <div>
                <h4 class="font-semibold text-white mb-4">Patient Guide</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('health.tips')); ?>"     class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Health Tips</a></li>
                    <li><a href="<?php echo e(route('patient.info')); ?>"    class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Patient Information</a></li>
                    <li><a href="<?php echo e(route('faq')); ?>"              class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>FAQ</a></li>
                    <li><a href="<?php echo e(route('visiting.hours')); ?>"  class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Visiting Hours</a></li>
                    <li><a href="<?php echo e(route('patient.rights')); ?>"  class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Patient Rights</a></li>
                    <li><a href="<?php echo e(route('appointment')); ?>"     class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Book Appointment</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>"         class="hover:text-white hover:pl-1 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Contact Us</a></li>
                </ul>
            </div>

            
            <div>
                <h4 class="font-semibold text-white mb-4">Contact Us</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex gap-3"><i class="fas fa-map-marker-alt text-primary-500 mt-1 w-4"></i><span><?php echo e($settings['site_address'] ?? ''); ?></span></li>
                    <li class="flex gap-3"><i class="fas fa-phone text-primary-500 mt-1 w-4"></i><a href="tel:<?php echo e($settings['site_phone'] ?? ''); ?>" class="hover:text-white"><?php echo e($settings['site_phone'] ?? ''); ?></a></li>
                    <li class="flex gap-3"><i class="fas fa-envelope text-primary-500 mt-1 w-4"></i><a href="mailto:<?php echo e($settings['site_email'] ?? ''); ?>" class="hover:text-white"><?php echo e($settings['site_email'] ?? ''); ?></a></li>
                    <li class="flex gap-3"><i class="fas fa-clock text-primary-500 mt-1 w-4"></i><span><?php echo e($settings['site_hours'] ?? ''); ?></span></li>
                    <li class="mt-4">
                        <a href="<?php echo e(route('appointment')); ?>" class="btn-primary text-white px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 justify-center w-full">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-400">
            <p>&copy; <?php echo e(date('Y')); ?> <?php echo e($settings['site_name'] ?? 'Semere Primary Hospital'); ?>. All rights reserved.</p>
            <p>Built with <i class="fas fa-heart text-red-500 mx-1"></i> for better healthcare</p>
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
<?php echo $__env->yieldPushContent('scripts'); ?>
<?php if (isset($component)) { $__componentOriginal03177c265acb18dcea31d30d120be27c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal03177c265acb18dcea31d30d120be27c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ai-chat','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ai-chat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal03177c265acb18dcea31d30d120be27c)): ?>
<?php $attributes = $__attributesOriginal03177c265acb18dcea31d30d120be27c; ?>
<?php unset($__attributesOriginal03177c265acb18dcea31d30d120be27c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal03177c265acb18dcea31d30d120be27c)): ?>
<?php $component = $__componentOriginal03177c265acb18dcea31d30d120be27c; ?>
<?php unset($__componentOriginal03177c265acb18dcea31d30d120be27c); ?>
<?php endif; ?>
</body>
</html>
<?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/layouts/app.blade.php ENDPATH**/ ?>