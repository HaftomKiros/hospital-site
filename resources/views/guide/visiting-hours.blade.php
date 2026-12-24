@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Visiting Hours' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="Patient Guide"
    title="Visiting Hours"
    subtitle="Know when you can visit your loved ones at {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}"
>
</x-page-banner>

<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        {{-- General hours --}}
        <div class="text-center mb-12">
            <span class="section-badge"><i class="fas fa-clock text-xs"></i> Opening Hours</span>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-4">Hospital Hours</h2>
        </div>

        <div class="grid sm:grid-cols-3 gap-5 mb-8">
            @foreach([
                ['fas fa-hospital','bg-primary-600 text-white',   'Outpatient (OPD)',  'Mon "“ Sat','8:00 AM "“ 8:00 PM','Closed on public holidays (emergency always open)'],
                ['fas fa-ambulance','bg-red-500 text-white',   'Emergency Unit',    'Every Day','24 Hours / 7 Days','Never closed "” always staffed and ready'],
                ['fas fa-flask','bg-green-600 text-white',     'Laboratory',        'Mon "“ Sat','7:30 AM "“ 6:00 PM','Urgent tests available outside normal hours'],
            ] as [$icon,$bg,$name,$days,$hours,$note])
            <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                <div class="{{ $bg }} p-5 text-center">
                    <i class="{{ $icon }} text-3xl mb-2"></i>
                    <h3 class="font-bold text-lg">{{ $name }}</h3>
                </div>
                <div class="p-5 text-center bg-white">
                    <div class="text-gray-500 text-sm mb-1">{{ $days }}</div>
                    <div class="text-2xl font-extrabold text-gray-900 mb-2">{{ $hours }}</div>
                    <p class="text-gray-400 text-xs">{{ $note }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Visiting schedule --}}
        <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 mb-10">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6 flex items-center gap-3">
                <span class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center"><i class="fas fa-users text-primary-600 text-sm"></i></span>
                Inpatient Visiting Schedule
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-primary-600 text-white">
                            <th class="px-5 py-3 text-left font-semibold rounded-tl-xl">Ward</th>
                            <th class="px-5 py-3 text-left font-semibold">Morning Visit</th>
                            <th class="px-5 py-3 text-left font-semibold">Afternoon Visit</th>
                            <th class="px-5 py-3 text-left font-semibold rounded-tr-xl">Max Visitors</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach([
                            ['General Ward',          '10:00 AM "“ 12:00 PM','4:00 PM "“ 6:00 PM','2 visitors'],
                            ['Maternity Ward',        '10:00 AM "“ 12:00 PM','4:00 PM "“ 6:00 PM','Spouse only outside hours'],
                            ['Pediatrics Ward',       'Parent stays 24/7',  'Parent stays 24/7','1 parent at all times'],
                            ['Surgical Ward',         '10:00 AM "“ 11:30 AM','5:00 PM "“ 6:30 PM','1 visitor only'],
                            ['Private Rooms',         'Flexible',           'Flexible',          '2 visitors at a time'],
                            ['ICU / HDU',             'By arrangement only','By arrangement only','1 immediate family member'],
                        ] as [$ward,$morning,$afternoon,$max])
                        <tr class="hover:bg-green-50/40">
                            <td class="px-5 py-3.5 font-semibold text-gray-800">{{ $ward }}</td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $morning }}</td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $afternoon }}</td>
                            <td class="px-5 py-3.5">
                                <span class="bg-green-100 text-primary-700 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $max }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Rules --}}
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-green-50 rounded-2xl p-6 border border-blue-100">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle text-primary-600"></i> Visitor Guidelines
                </h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    @foreach(['Sign in at the reception before visiting','Wash or sanitise your hands before entering a ward','Speak quietly and avoid disturbing other patients','Bring small, practical gifts (not flowers in clinical areas)','Follow all instructions from nursing staff','Respect patient privacy at all times'] as $rule)
                    <li class="flex items-start gap-2"><i class="fas fa-check text-blue-400 mt-0.5 flex-shrink-0 text-xs"></i>{{ $rule }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-red-50 rounded-2xl p-6 border border-red-100">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-times-circle text-red-500"></i> Please Do Not
                </h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    @foreach(['Visit if you are unwell, have a fever or cough','Bring food without checking with the nursing staff','Use mobile phones loudly in wards','Disturb other patients in their beds','Bring children under 10 years into clinical wards','Exceed the allowed number of visitors per patient'] as $rule)
                    <li class="flex items-start gap-2"><i class="fas fa-times text-red-400 mt-0.5 flex-shrink-0 text-xs"></i>{{ $rule }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Contact --}}
        <div class="mt-10 bg-slate-50 rounded-2xl p-6 border border-slate-200 flex flex-wrap gap-4 items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Need More Information?</h3>
                <p class="text-gray-500 text-sm">Call our reception for specific ward enquiries.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="tel:{{ $settings['site_phone'] ?? '' }}" class="btn-primary text-white px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                    <i class="fas fa-phone"></i> {{ $settings['site_phone'] ?? 'Call Us' }}
                </a>
                <a href="{{ route('contact') }}" class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 transition">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>

    </div>
</section>

@endsection





