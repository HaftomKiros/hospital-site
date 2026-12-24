@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Patient Information' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="Patient Guide"
    title="Patient Information"
    subtitle="Everything you need to know before, during and after your visit"
>
</x-page-banner>

<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-10">

        {{-- Your First Visit --}}
        <div class="admin-card p-8 rounded-3xl border border-gray-100 shadow-sm" style="border-radius:1.5rem;">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6 flex items-center gap-3">
                <span class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center"><i class="fas fa-door-open text-primary-600 text-sm"></i></span>
                Your First Visit
            </h2>
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-800 mb-3">What to Bring</h3>
                    <ul class="space-y-2">
                        @foreach(['National ID or any valid identification','Previous medical records or test results','List of current medications you are taking','Insurance card (if applicable)','Referral letter (if referred from another facility)'] as $item)
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-600 mt-1 flex-shrink-0 text-xs"></i>{{ $item }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 mb-3">Registration Process</h3>
                    <div class="space-y-3">
                        @foreach(['Arrive at the reception and register your details','Receive your patient card and queue number','Wait to be called to the consulting room','See the doctor, receive diagnosis and treatment plan','Collect prescriptions from the pharmacy if needed'] as $i => $step)
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">{{ $i+1 }}</span>
                            <span class="text-sm text-gray-600">{{ $step }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Outpatient vs Inpatient --}}
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-green-50 rounded-3xl p-7 border border-blue-100">
                <div class="w-12 h-12 bg-primary-600 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-clinic-medical text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-extrabold text-gray-900 mb-3">Outpatient Services (OPD)</h3>
                <p class="text-gray-600 text-sm mb-4">You visit the clinic, receive diagnosis and treatment, and return home the same day.</p>
                <ul class="space-y-1.5 text-sm text-gray-600">
                    @foreach(['General consultations','Wound dressing and injections','Antenatal care check-ups','Vaccination and immunisation','Routine laboratory tests'] as $item)
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-blue-400 text-[6px]"></i>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-purple-50 rounded-3xl p-7 border border-purple-100">
                <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-bed text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-extrabold text-gray-900 mb-3">Inpatient Admission</h3>
                <p class="text-gray-600 text-sm mb-4">You are admitted to a ward for one or more nights for monitoring and treatment.</p>
                <ul class="space-y-1.5 text-sm text-gray-600">
                    @foreach(['Admission following surgery','Serious illness requiring observation','Post-delivery maternity care','IV medication and fluid management','Recovery from procedures'] as $item)
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-purple-400 text-[6px]"></i>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Payment --}}
        <div class="bg-amber-50 rounded-3xl p-8 border border-amber-100">
            <h2 class="text-xl font-extrabold text-gray-900 mb-5 flex items-center gap-3">
                <span class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center"><i class="fas fa-credit-card text-amber-600 text-sm"></i></span>
                Payment &amp; Billing
            </h2>
            <div class="grid sm:grid-cols-2 gap-6 text-sm text-gray-600">
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Payment Methods</h3>
                    <ul class="space-y-1.5">
                        @foreach(['Cash payment at the billing desk','Mobile money / bank transfer','Insurance cover (pre-authorisation required)','Government health scheme coverage'] as $item)
                        <li class="flex items-center gap-2"><i class="fas fa-check-circle text-amber-500 text-xs"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Billing Information</h3>
                    <ul class="space-y-1.5">
                        @foreach(['An itemised receipt is provided for all payments','Enquire about payment plans for large bills','Keep all receipts for insurance reimbursement','Billing queries: contact the finance desk directly'] as $item)
                        <li class="flex items-center gap-2"><i class="fas fa-info-circle text-amber-500 text-xs"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- Our Doctors --}}
        <div>
            <div class="text-center mb-8">
                <span class="section-badge"><i class="fas fa-user-md text-xs"></i> Meet Our Doctors</span>
                <h2 class="text-2xl font-extrabold text-gray-900 mt-4">Book an Appointment</h2>
                <p class="text-gray-500 mt-2">Choose your preferred doctor or let us assign the most suitable one.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach($doctors->take(4) as $doctor)
                <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 text-center">
                    <div class="h-32 sm:h-44 overflow-hidden">
                        <img src="{{ $doctor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&background=1a56db&color=fff&size=400' }}"
                             alt="{{ $doctor->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-3 sm:p-4">
                        <h3 class="font-bold text-gray-900 text-xs sm:text-sm">{{ $doctor->name }}</h3>
                        <p class="text-primary-600 text-xs font-medium mt-0.5">{{ $doctor->getLocalSpecialty() }}</p>
                        <a href="{{ route('appointment') }}" class="mt-2 w-full bg-green-50 hover:bg-primary-600 hover:text-white text-primary-600 py-1.5 rounded-lg text-xs font-semibold text-center block transition">
                            Book
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-6">
                <a href="{{ route('appointment') }}" class="btn-primary text-white px-8 py-3 rounded-xl font-semibold inline-flex items-center gap-2">
                    <i class="fas fa-calendar-check"></i> Book Appointment Online
                </a>
            </div>
        </div>

    </div>
</section>

@endsection





