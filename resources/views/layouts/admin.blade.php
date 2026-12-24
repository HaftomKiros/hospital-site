<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Semere Primary Hospital Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

        /* ── Sidebar ── */
        .sidebar-link {
            display:flex; align-items:center; gap:10px;
            padding:9px 14px; border-radius:10px;
            color:#94a3b8; font-size:.85rem; font-weight:500;
            transition:all .18s; text-decoration:none; white-space:nowrap;
        }
        .sidebar-link:hover { background:rgba(255,255,255,.07); color:#e2e8f0; }
        .sidebar-link.active { background:linear-gradient(135deg,#1a56db,#1e40af); color:#fff; box-shadow:0 4px 12px rgba(26,86,219,.35); }
        .sidebar-link i { width:16px; text-align:center; font-size:.8rem; flex-shrink:0; }
        .sidebar-section { font-size:.68rem; font-weight:700; color:#475569; letter-spacing:.08em; text-transform:uppercase; padding:0 14px; margin:16px 0 6px; }

        /* ── Badge ── */
        .nav-badge { display:inline-flex; align-items:center; justify-content:center; min-width:18px; height:18px; padding:0 5px; border-radius:999px; font-size:.65rem; font-weight:800; margin-left:auto; }

        /* ── Btn helpers ── */
        .btn { display:inline-flex; align-items:center; gap:7px; font-weight:600; border-radius:10px; transition:all .18s; cursor:pointer; white-space:nowrap; border:none; }
        .btn-sm { font-size:.78rem; padding:6px 14px; }
        .btn-md { font-size:.85rem; padding:9px 18px; }
        .btn-lg { font-size:.9rem; padding:11px 24px; }
        .btn-primary   { background:linear-gradient(135deg,#1a56db,#1e40af); color:#fff; }
        .btn-primary:hover   { box-shadow:0 6px 16px rgba(26,86,219,.4); transform:translateY(-1px); }
        .btn-success   { background:#16a34a; color:#fff; }
        .btn-success:hover   { background:#15803d; }
        .btn-warning   { background:#d97706; color:#fff; }
        .btn-warning:hover   { background:#b45309; }
        .btn-danger    { background:#dc2626; color:#fff; }
        .btn-danger:hover    { background:#b91c1c; }
        .btn-ghost     { background:#f1f5f9; color:#374151; }
        .btn-ghost:hover     { background:#e2e8f0; }
        .btn-outline   { background:transparent; border:1.5px solid #e2e8f0; color:#374151; }
        .btn-outline:hover   { background:#f8fafc; }

        /* ── Cards ── */
        .admin-card { background:#fff; border-radius:16px; border:1px solid #f1f5f9; box-shadow:0 1px 8px rgba(0,0,0,.04); }

        /* ── Status badges ── */
        .status-badge { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:999px; font-size:.72rem; font-weight:700; }

        /* ── Table ── */
        .admin-table th { font-size:.7rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:.06em; padding:14px 16px; text-align:left; background:#f8fafc; }
        .admin-table td { padding:14px 16px; font-size:.85rem; color:#374151; border-top:1px solid #f1f5f9; vertical-align:middle; }
        .admin-table tr:hover td { background:#fafbff; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width:4px; height:4px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#334155; border-radius:999px; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 min-h-screen">

{{-- ═══ PAGE LOADER ═══ --}}
<div id="pageLoader"
     style="position:fixed;inset:0;z-index:99999;
            background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 50%,#1d4ed8 100%);
            display:flex;flex-direction:column;align-items:center;justify-content:center;
            transition:opacity .5s ease, visibility .5s ease;">

    {{-- Logo with pulse rings --}}
    <div style="position:relative;width:100px;height:100px;margin-bottom:24px;">
        <div style="position:absolute;inset:-20px;border-radius:50%;
                    border:2px solid rgba(255,255,255,0.12);
                    animation:loaderRing 2s ease-out infinite;"></div>
        <div style="position:absolute;inset:-10px;border-radius:50%;
                    border:2px solid rgba(255,255,255,0.18);
                    animation:loaderRing 2s ease-out infinite .4s;"></div>
        <div style="position:absolute;inset:0;border-radius:50%;
                    background:rgba(255,255,255,0.12);
                    backdrop-filter:blur(4px);
                    border:2px solid rgba(255,255,255,0.3);"></div>
        <img src="{{ !empty($settings['site_logo']) ? $settings['site_logo'] : asset('images/semere_logo.png') }}"
             style="position:absolute;inset:0;width:100%;height:100%;
                    object-fit:contain;padding:16px;border-radius:50%;"
             alt="Logo"
             onerror="this.style.display='none';">
        <div style="position:absolute;inset:0;border-radius:50%;
                    background:rgba(99,179,237,0.2);
                    animation:loaderPulse 1.8s ease-in-out infinite;"></div>
    </div>

    {{-- Name + bar --}}
    <div style="text-align:center;">
        <div style="color:#fff;font-size:1.1rem;font-weight:800;
                    letter-spacing:.04em;margin-bottom:4px;
                    animation:loaderFade 1.2s ease-in-out infinite alternate;">
            {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}
        </div>
        <div style="color:rgba(191,219,254,0.85);font-size:.75rem;font-weight:500;
                    margin-bottom:20px;letter-spacing:.02em;">
            Admin Panel
        </div>
        <div style="width:160px;height:3px;background:rgba(255,255,255,0.15);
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
        window.addEventListener('load', function() { setTimeout(hideLoader, 300); });
        setTimeout(hideLoader, 4000);
    }
})();
</script>

<div class="flex min-h-screen">

    {{-- ═══════════ SIDEBAR ═══════════ --}}
    <aside id="sidebar" class="w-60 bg-slate-900 flex flex-col fixed inset-y-0 z-50 transition-transform duration-300 -translate-x-full lg:translate-x-0 shadow-2xl">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-700/60">
            <img src="{{ !empty($settings['site_logo']) ? $settings['site_logo'] : asset('images/semere_logo.png') }}" alt="Logo" class="w-9 h-9 rounded-xl object-contain flex-shrink-0">
            <div class="min-w-0">
                <div class="font-bold text-white text-xs leading-tight">Semere Primary Hospital</div>
                <div class="text-[10px] text-blue-400 font-medium">Admin Panel</div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-3 py-3">

            <p class="sidebar-section">Main</p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link @if(request()->routeIs('admin.dashboard')) active @endif">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <p class="sidebar-section">Content</p>
            <a href="{{ route('admin.services.index') }}" class="sidebar-link @if(request()->routeIs('admin.services*')) active @endif">
                <i class="fas fa-stethoscope"></i> Services
            </a>
            <a href="{{ route('admin.doctors.index') }}" class="sidebar-link @if(request()->routeIs('admin.doctors*')) active @endif">
                <i class="fas fa-user-md"></i> Doctors
            </a>
            <a href="{{ route('admin.facilities.index') }}" class="sidebar-link @if(request()->routeIs('admin.facilities*')) active @endif">
                <i class="fas fa-building"></i> Facilities
            </a>
            <a href="{{ route('admin.departments.index') }}" class="sidebar-link @if(request()->routeIs('admin.departments*')) active @endif">
                <i class="fas fa-stethoscope"></i> Departments
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link @if(request()->routeIs('admin.testimonials*')) active @endif">
                <i class="fas fa-quote-left"></i> Testimonials
            </a>
            <a href="{{ route('admin.news.index') }}" class="sidebar-link @if(request()->routeIs('admin.news*')) active @endif">
                <i class="fas fa-newspaper"></i> News &amp; Events
                @php $draftNews = \App\Models\News::where('status','draft')->count(); @endphp
                @if($draftNews)<span class="nav-badge bg-amber-500 text-white">{{ $draftNews }}</span>@endif
            </a>

            <p class="sidebar-section">Operations</p>
            <a href="{{ route('admin.appointments.index') }}" class="sidebar-link @if(request()->routeIs('admin.appointments*')) active @endif">
                <i class="fas fa-calendar-check"></i> Appointments
                @php $pA = \App\Models\Appointment::where('status','pending')->count(); @endphp
                @if($pA)<span class="nav-badge bg-amber-500 text-white">{{ $pA }}</span>@endif
            </a>
            <a href="{{ route('admin.contacts.index') }}" class="sidebar-link @if(request()->routeIs('admin.contacts*')) active @endif">
                <i class="fas fa-envelope"></i> Messages
                @php $uM = \App\Models\Contact::where('is_read',false)->count(); @endphp
                @if($uM)<span class="nav-badge bg-red-500 text-white">{{ $uM }}</span>@endif
            </a>

            <a href="{{ route('admin.news.index') }}" class="sidebar-link @if(request()->routeIs('admin.news*')) active @endif">
                <i class="fas fa-newspaper"></i> News &amp; Events
                @php $draftNews = \App\Models\News::where('status','draft')->count(); @endphp
                @if($draftNews)<span class="nav-badge bg-amber-500 text-white">{{ $draftNews }}</span>@endif
            </a>

            <p class="sidebar-section">Careers</p>
            <a href="{{ route('admin.vacancies.index') }}" class="sidebar-link @if(request()->routeIs('admin.vacancies*')) active @endif">
                <i class="fas fa-briefcase"></i> Job Vacancies
            </a>
            <a href="{{ route('admin.applications.index') }}" class="sidebar-link @if(request()->routeIs('admin.applications*')) active @endif">
                <i class="fas fa-file-alt"></i> Applications
                @php $newApps = \App\Models\JobApplication::where('is_read',false)->count(); @endphp
                @if($newApps)<span class="nav-badge bg-red-500 text-white">{{ $newApps }}</span>@endif
            </a>

            <p class="sidebar-section">System</p>
            <a href="{{ route('admin.settings') }}" class="sidebar-link @if(request()->routeIs('admin.settings')) active @endif">
                <i class="fas fa-sliders-h"></i> Site Settings
            </a>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>

        </nav>

        {{-- User Info + Logout --}}
        <div class="border-t border-slate-700/60 p-3">
            <div class="flex items-center gap-3 px-2 py-2 mb-2">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-full text-red-400 hover:!bg-red-900/30 hover:!text-red-300">
                    <i class="fas fa-sign-out-alt"></i> Sign Out
                </button>
            </form>
        </div>

    </aside>

    {{-- ═══════════ MAIN AREA ═══════════ --}}
    <div class="flex-1 flex flex-col lg:ml-60 min-w-0 min-h-screen">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-slate-200 px-5 py-3.5 flex justify-between items-center sticky top-0 z-40 shadow-sm">
            <div class="flex items-center gap-4">
                {{-- Mobile menu toggle --}}
                <button id="sidebarToggle" class="lg:hidden w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 transition">
                    <i class="fas fa-bars text-sm" id="burgerIcon"></i>
                </button>
                <div>
                    <h1 class="font-bold text-slate-800 text-sm leading-tight">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-400">@yield('page-subtitle', 'Semere Primary Hospital Admin')</p>
                </div>
            </div>

            {{-- Header actions --}}
            <div class="flex items-center gap-2.5">
                {{-- Appointment badge --}}
                @php $pBadge = \App\Models\Appointment::where('status','pending')->count(); @endphp
                @if($pBadge)
                <a href="{{ route('admin.appointments.index', ['status'=>'pending']) }}"
                   class="hidden sm:flex items-center gap-2 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-3 py-2 rounded-xl text-xs font-semibold transition">
                    <i class="fas fa-clock"></i>
                    {{ $pBadge }} Pending
                </a>
                @endif

                {{-- New appointment --}}
                <a href="{{ route('appointment') }}" target="_blank"
                   class="btn btn-primary btn-sm hidden sm:flex">
                    <i class="fas fa-calendar-plus text-xs"></i>
                    New Appointment
                </a>

                {{-- Profile avatar --}}
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                </div>
            </div>
        </header>

        {{-- Flash / Error alerts --}}
        <div class="px-5 pt-4 space-y-3">
            @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                <i class="fas fa-check-circle text-emerald-500 flex-shrink-0"></i>
                <span class="flex-1">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600 ml-2"><i class="fas fa-times"></i></button>
            </div>
            @endif
            @if(session('error'))
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                <i class="fas fa-exclamation-circle text-red-500 flex-shrink-0"></i>
                <span class="flex-1">{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 ml-2"><i class="fas fa-times"></i></button>
            </div>
            @endif
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                <div class="font-semibold flex items-center gap-2 mb-2">
                    <i class="fas fa-exclamation-triangle text-red-500"></i> Please fix the following errors:
                </div>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto px-5 pb-10">
            @yield('content')
        </main>

    </div>
</div>

{{-- Sidebar overlay (mobile) --}}
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

<script>
(function(){
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const toggle   = document.getElementById('sidebarToggle');
    const burger   = document.getElementById('burgerIcon');

    function openSidebar(){
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        burger.classList.replace('fa-bars','fa-times');
    }
    function closeSidebar(){
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        burger.classList.replace('fa-times','fa-bars');
    }

    toggle.addEventListener('click', function(){
        sidebar.classList.contains('-translate-x-full') ? openSidebar() : closeSidebar();
    });
    overlay.addEventListener('click', closeSidebar);
})();
</script>
<script>
// Global lang-input tab switcher - used by x-lang-input component
function switchLangTab(uid, lang) {
    ['en','am','ti'].forEach(function(l) {
        var tab = document.getElementById(uid + '_tab_' + l);
        var btn = document.getElementById(uid + '_btn_' + l);
        if (!tab || !btn) return;
        if (l === lang) {
            tab.classList.remove('hidden');
            btn.classList.add('border-blue-600','text-blue-700','bg-white');
            btn.classList.remove('border-transparent','text-slate-500');
        } else {
            tab.classList.add('hidden');
            btn.classList.remove('border-blue-600','text-blue-700','bg-white');
            btn.classList.add('border-transparent','text-slate-500');
        }
    });
}
</script>
@stack('scripts')
</body>
</html>
