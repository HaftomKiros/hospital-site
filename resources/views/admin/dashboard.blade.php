@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back — here\'s what\'s happening today')

@section('content')

{{-- ══════════════════════════════════════
     ROW 1 — 4 Main Stat Cards
══════════════════════════════════════ --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mt-5">

    @php
    $mainCards = [
        [
            'url'     => route('admin.appointments.index'),
            'icon'    => 'fas fa-calendar-check',
            'iconBg'  => 'bg-blue-100',
            'iconCol' => 'text-blue-600',
            'hoverBg' => 'group-hover:bg-blue-600',
            'linkCol' => 'text-blue-600',
            'badge'   => null,
            'count'   => $totalAppts,
            'label'   => 'Total Appointments',
            'link'    => 'View all',
        ],
        [
            'url'     => route('admin.appointments.index', ['status'=>'pending']),
            'icon'    => 'fas fa-clock',
            'iconBg'  => 'bg-amber-100',
            'iconCol' => 'text-amber-500',
            'hoverBg' => 'group-hover:bg-amber-500',
            'linkCol' => 'text-amber-600',
            'badge'   => $pendingAppts > 0 ? ['bg-amber-100 text-amber-700', 'Action needed'] : null,
            'count'   => $pendingAppts,
            'label'   => 'Pending Appointments',
            'link'    => 'Review now',
        ],
        [
            'url'     => route('admin.doctors.index'),
            'icon'    => 'fas fa-user-md',
            'iconBg'  => 'bg-emerald-100',
            'iconCol' => 'text-emerald-600',
            'hoverBg' => 'group-hover:bg-emerald-600',
            'linkCol' => 'text-emerald-600',
            'badge'   => null,
            'count'   => $doctorsCount,
            'label'   => 'Doctors',
            'link'    => 'Manage team',
        ],
        [
            'url'     => route('admin.contacts.index'),
            'icon'    => 'fas fa-envelope',
            'iconBg'  => 'bg-red-100',
            'iconCol' => 'text-red-500',
            'hoverBg' => 'group-hover:bg-red-500',
            'linkCol' => 'text-red-600',
            'badge'   => $unreadMessages > 0 ? ['bg-red-100 text-red-700', 'Unread'] : null,
            'count'   => $unreadMessages,
            'label'   => 'New Messages',
            'link'    => 'Read inbox',
        ],
    ];
    @endphp

    @foreach($mainCards as $card)
    <a href="{{ $card['url'] }}"
       class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 {{ $card['iconBg'] }} {{ $card['hoverBg'] }} rounded-xl flex items-center justify-center transition-colors">
                <i class="{{ $card['icon'] }} {{ $card['iconCol'] }} group-hover:text-white text-lg transition-colors"></i>
            </div>
            @if($card['badge'])
            <span class="text-xs font-bold {{ $card['badge'][0] }} px-2.5 py-1 rounded-full">{{ $card['badge'][1] }}</span>
            @else
            <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full">—</span>
            @endif
        </div>
        <div class="text-3xl font-black text-slate-800">{{ $card['count'] }}</div>
        <div class="text-sm text-slate-500 font-medium mt-1">{{ $card['label'] }}</div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-1 text-xs {{ $card['linkCol'] }} font-semibold">
            {{ $card['link'] }} <i class="fas fa-arrow-right text-[10px]"></i>
        </div>
    </a>
    @endforeach

</div>

{{-- ══════════════════════════════════════
     ROW 2 — 3 Secondary Stats
══════════════════════════════════════ --}}
<div class="grid grid-cols-3 gap-4 mt-4">
    @foreach([
        ['fas fa-stethoscope', 'bg-blue-100',    'text-blue-600',    'group-hover:bg-blue-600',    'group-hover:text-blue-500',    $servicesCount,   'Services',    route('admin.services.index')],
        ['fas fa-building',    'bg-violet-100',  'text-violet-600',  'group-hover:bg-violet-600',  'group-hover:text-violet-500',  $facilitiesCount, 'Departments', route('admin.facilities.index')],
        ['fas fa-quote-left',  'bg-emerald-100', 'text-emerald-600', 'group-hover:bg-emerald-600', 'group-hover:text-emerald-500', $testimonialCount,'Testimonials',route('admin.testimonials.index')],
    ] as [$icon,$ibg,$icol,$hbg,$hchev,$count,$label,$url])
    <a href="{{ $url }}"
       class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-center gap-4 group">
        <div class="w-11 h-11 {{ $ibg }} {{ $hbg }} rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
            <i class="{{ $icon }} {{ $icol }} group-hover:text-white text-base transition-colors"></i>
        </div>
        <div class="min-w-0">
            <div class="text-2xl font-black text-slate-800">{{ $count }}</div>
            <div class="text-xs text-slate-500 font-medium">{{ $label }}</div>
        </div>
        <i class="fas fa-chevron-right text-slate-300 text-xs ml-auto {{ $hchev }} transition-colors"></i>
    </a>
    @endforeach
</div>

{{-- ══════════════════════════════════════
     ROW 3 — Quick Actions (white card)
══════════════════════════════════════ --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mt-4">
    <h3 class="font-bold text-slate-700 text-sm mb-5 flex items-center gap-2">
        <span class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-bolt text-amber-500 text-xs"></i>
        </span>
        Quick Actions
    </h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach([
            [route('admin.services.create'),     'fas fa-plus',         '#2563eb', '#1d4ed8', 'Add Service'],
            [route('admin.doctors.create'),      'fas fa-user-plus',    '#059669', '#047857', 'Add Doctor'],
            [route('admin.facilities.create'),   'fas fa-building',     '#7c3aed', '#6d28d9', 'Add Department'],
            [route('admin.testimonials.create'), 'fas fa-star',         '#d97706', '#b45309', 'Add Testimonial'],
            [route('admin.appointments.index'),  'fas fa-calendar-alt', '#475569', '#334155', 'Appointments'],
            [route('admin.settings'),            'fas fa-sliders-h',    '#e11d48', '#be123c', 'Settings'],
        ] as [$url,$icon,$color,$hover,$label])
        <a href="{{ $url }}"
           style="background-color:{{ $color }}"
           onmouseover="this.style.backgroundColor='{{ $hover }}'"
           onmouseout="this.style.backgroundColor='{{ $color }}'"
           class="flex flex-col items-center justify-center gap-3 text-white py-5 px-3 rounded-2xl text-xs font-bold text-center transition-all hover:shadow-xl hover:-translate-y-1 shadow-md select-none">
            <i class="{{ $icon }} text-2xl"></i>
            <span class="leading-tight">{{ $label }}</span>
        </a>
        @endforeach
    </div>
</div>

{{-- ══════════════════════════════════════
     ROW 4 — Visitor Analytics
══════════════════════════════════════ --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mt-4">
    <div class="flex flex-wrap justify-between items-center mb-5 gap-3">
        <h3 class="font-bold text-slate-700 text-sm flex items-center gap-2">
            <span class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-chart-line text-blue-500 text-xs"></i>
            </span>
            Website Visitor Analytics
        </h3>
        <span class="text-xs text-slate-400 bg-slate-100 px-3 py-1.5 rounded-full font-medium">
            <i class="fas fa-circle text-emerald-400 text-[8px] mr-1"></i> Live tracking
        </span>
    </div>

    {{-- Visitor stat pills --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        @foreach([
            ['fas fa-eye',         'bg-blue-50   text-blue-600',   'bg-blue-100',   $totalVisits,   'Total Visits'],
            ['fas fa-users',       'bg-indigo-50 text-indigo-600', 'bg-indigo-100', $uniqueVisitors,'Unique Visitors'],
            ['fas fa-sun',         'bg-amber-50  text-amber-600',  'bg-amber-100',  $todayVisits,   'Today Visits'],
            ['fas fa-user-check',  'bg-emerald-50 text-emerald-600','bg-emerald-100',$todayUnique,  'Today Unique'],
            ['fas fa-calendar-week','bg-purple-50 text-purple-600','bg-purple-100', $weekVisits,    'This Week'],
            ['fas fa-calendar-alt','bg-rose-50   text-rose-600',   'bg-rose-100',   $monthVisits,   'This Month'],
        ] as [$icon,$textCls,$iconBg,$val,$lbl])
        <div class="{{ str_contains($textCls,'bg-') ? explode(' ',$textCls)[0] : '' }} rounded-2xl p-4 border border-slate-100 text-center">
            <div class="w-9 h-9 {{ $iconBg }} rounded-xl flex items-center justify-center mx-auto mb-2">
                <i class="{{ $icon }} {{ explode(' ',$textCls)[1] }} text-sm"></i>
            </div>
            <div class="text-2xl font-black text-slate-800">{{ number_format($val) }}</div>
            <div class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight">{{ $lbl }}</div>
        </div>
        @endforeach
    </div>

    {{-- Last 7 Days Bar Chart --}}
    <div class="border-t border-slate-100 pt-5">
        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-4">Last 7 Days</h4>
        @php $maxV = max(array_column($chart7Days,'visits') ?: [1]); @endphp
        <div class="flex items-end gap-2 h-28">
            @foreach($chart7Days as $day)
            @php
                $h = $maxV > 0 ? max(4, round(($day['visits'] / $maxV) * 100)) : 4;
            @endphp
            <div class="flex-1 flex flex-col items-center gap-1 group relative">
                {{-- Tooltip --}}
                <div class="absolute bottom-full mb-1 hidden group-hover:flex flex-col items-center z-10">
                    <div class="bg-slate-800 text-white text-[10px] font-semibold px-2 py-1 rounded-lg whitespace-nowrap shadow-lg">
                        {{ $day['full'] }}: {{ $day['visits'] }} visits
                    </div>
                    <div class="w-2 h-2 bg-slate-800 rotate-45 -mt-1"></div>
                </div>
                {{-- Bar --}}
                <div class="w-full rounded-t-xl transition-all duration-300
                            {{ $loop->last ? 'bg-blue-600' : 'bg-blue-200 group-hover:bg-blue-500' }}"
                     style="height: {{ $h }}%"></div>
                <div class="text-[10px] text-slate-400 font-medium">{{ $day['date'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Top Pages --}}
    @if($topPages->count())
    <div class="border-t border-slate-100 pt-5 mt-4">
        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-4">Top Pages</h4>
        <div class="space-y-2">
            @foreach($topPages as $pg)
            @php $pct = $totalVisits > 0 ? round(($pg->visits / $totalVisits) * 100) : 0; @endphp
            <div class="flex items-center gap-3">
                <div class="w-28 sm:w-40 truncate text-xs text-slate-600 font-medium flex-shrink-0">
                    {{ $pg->page === '/' ? 'Home' : ucfirst(trim($pg->page, '/')) }}
                </div>
                <div class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div class="bg-blue-500 h-2 rounded-full transition-all duration-500"
                         style="width: {{ $pct }}%"></div>
                </div>
                <div class="text-xs font-bold text-slate-600 w-10 text-right flex-shrink-0">{{ $pg->visits }}</div>
                <div class="text-xs text-slate-400 w-8 text-right flex-shrink-0">{{ $pct }}%</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- ══════════════════════════════════════
     ROW 5 — Recent Appointments + Messages
══════════════════════════════════════ --}}
<div class="grid lg:grid-cols-5 gap-5 mt-4">

    {{-- Appointments --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 lg:col-span-3">
        <div class="flex justify-between items-center mb-5">
            <h3 class="font-bold text-slate-700 text-sm flex items-center gap-2">
                <span class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-check text-blue-500 text-xs"></i>
                </span>
                Recent Appointments
            </h3>
            <a href="{{ route('admin.appointments.index') }}"
               class="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1">
                View all <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        @if($recentAppts->count())
        <div class="space-y-1.5">
            @foreach($recentAppts as $appt)
            @php
                $sc = ['pending'=>['bg-amber-100','text-amber-700'],'confirmed'=>['bg-emerald-100','text-emerald-700'],'cancelled'=>['bg-red-100','text-red-700'],'completed'=>['bg-blue-100','text-blue-700']][$appt->status]??['bg-slate-100','text-slate-600'];
            @endphp
            <a href="{{ route('admin.appointments.show', $appt) }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-xs font-black">{{ strtoupper(substr($appt->patient_name,0,1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-slate-800 text-sm truncate">{{ $appt->patient_name }}</div>
                    <div class="text-xs text-slate-400">
                        {{ $appt->preferred_date->format('M d, Y') }}
                        @if($appt->department) &bull; {{ $appt->department }}@endif
                    </div>
                </div>
                <span class="status-badge {{ $sc[0] }} {{ $sc[1] }} capitalize text-[11px] flex-shrink-0">
                    {{ $appt->status }}
                </span>
                <i class="fas fa-chevron-right text-slate-200 text-xs group-hover:text-blue-400 transition-colors"></i>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 text-slate-400">
            <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar text-2xl opacity-30"></i>
            </div>
            <p class="text-sm font-medium">No appointments yet</p>
            <a href="{{ route('appointment') }}" target="_blank" class="btn btn-primary btn-sm mt-4 inline-flex">
                <i class="fas fa-plus"></i> New Appointment
            </a>
        </div>
        @endif
    </div>

    {{-- Messages --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 lg:col-span-2">
        <div class="flex justify-between items-center mb-5">
            <h3 class="font-bold text-slate-700 text-sm flex items-center gap-2">
                <span class="w-7 h-7 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-envelope text-red-500 text-xs"></i>
                </span>
                New Messages
            </h3>
            <a href="{{ route('admin.contacts.index') }}"
               class="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1">
                View all <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        @if($recentMessages->count())
        <div class="space-y-1.5">
            @foreach($recentMessages as $msg)
            <a href="{{ route('admin.contacts.show', $msg) }}"
               class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-xs font-black">{{ strtoupper(substr($msg->name,0,1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-slate-800 text-xs">{{ $msg->name }}</div>
                    <div class="text-xs text-slate-400 truncate mt-0.5">{{ $msg->subject ?? Str::limit($msg->message,45) }}</div>
                    <div class="text-[10px] text-slate-300 mt-0.5">{{ $msg->created_at->diffForHumans() }}</div>
                </div>
                <div class="w-2.5 h-2.5 bg-red-500 rounded-full mt-1 flex-shrink-0 ring-4 ring-red-100"></div>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 text-slate-400">
            <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-inbox text-2xl opacity-30"></i>
            </div>
            <p class="text-sm font-medium">All caught up!</p>
            <p class="text-xs text-slate-300 mt-1">No unread messages</p>
        </div>
        @endif
    </div>

</div>
@endsection
