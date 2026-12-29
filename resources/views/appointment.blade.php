@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Book Appointment at Semere Primary Hospital' . $sep . 'Alamata Town, Tigray, Ethiopia')
@section('meta_desc', 'Book a medical appointment at Semere Primary Hospital in Alamata Town, Tigray, Ethiopia. Choose your department and preferred date. Emergency services available 24/7.')
@section('meta_keywords', 'book appointment hospital Alamata, hospital appointment Tigray, medical appointment Alamata Ethiopia, Semere hospital appointment')

@section('content')
<x-page-banner
    label="Book Appointment"
    title="{{ $settings['appt_heading'] ?? __('site.nav_book_appointment') }}"
    subtitle="{{ $settings['appt_subheading'] ?? '' }}"
/>

<section class="py-12 sm:py-12 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">

        {{-- Important notice --}}
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 sm:p-5 mb-6 flex items-start gap-3">
            <i class="fas fa-info-circle text-amber-500 text-lg flex-shrink-0 mt-0.5"></i>
            <div class="text-sm text-amber-800">
                <strong>Please note:</strong> Submitting this form is a <strong>request</strong> only — it does not confirm your appointment.
                Our team will contact you by <strong>phone</strong> within 24 hours to confirm your booking.
                For urgent medical needs, please call us directly or visit our Emergency Unit (24/7).
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-gray-100">

            {{-- Success message --}}
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-2xl p-5 mb-8">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check-circle text-green-600 text-lg"></i>
                    </div>
                    <div>
                        <div class="font-bold text-green-800 text-base">Appointment Request Received!</div>
                        <div class="text-green-700 text-sm mt-1">Thank you. Your request has been submitted successfully.</div>
                        <ul class="mt-3 space-y-1.5 text-sm text-green-700">
                            <li class="flex items-center gap-2"><i class="fas fa-phone text-green-500 text-xs"></i> We will call you within <strong>24 hours</strong> to confirm your appointment.</li>
                            <li class="flex items-center gap-2"><i class="fas fa-clock text-green-500 text-xs"></i> If you do not hear from us, please call <strong>{{ $settings['site_phone'] ?? 'the hospital' }}</strong> directly.</li>
                            <li class="flex items-center gap-2"><i class="fas fa-exclamation-circle text-green-500 text-xs"></i> For emergencies, go directly to our Emergency Unit — open <strong>24/7</strong>.</li>
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            {{-- Privacy note --}}
            <div class="flex items-start gap-2 text-xs text-gray-400 mb-6 p-3 bg-gray-50 rounded-xl">
                <i class="fas fa-lock text-gray-400 mt-0.5 flex-shrink-0"></i>
                <span>Your personal information is kept strictly confidential and will only be used to process your appointment request. We do not share your details with third parties.</span>
            </div>

            <form action="{{ route('appointment.store') }}" method="POST" class="space-y-5 sm:space-y-6">
                @csrf
                {{-- Honeypot --}}
                <div style="display:none;" aria-hidden="true">
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
                    <input type="text" name="phone_confirm" value="" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="_form_time" value="{{ time() }}">

                {{-- Name + Phone (primary contact) --}}
                <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Full Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="patient_name" required value="{{ old('patient_name') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 @error('patient_name') border-red-400 @enderror"
                               placeholder="Your full name">
                        @error('patient_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Phone Number <span class="text-red-400">*</span>
                            <span class="text-xs text-primary-600 font-normal ml-1">(We will call this number)</span>
                        </label>
                        <input type="tel" name="phone" required value="{{ old('phone') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 @error('phone') border-red-400 @enderror"
                               placeholder="+251 911 000 000">
                        @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Email (optional) + Department --}}
                <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address
                            <span class="text-xs text-gray-400 font-normal ml-1">(optional)</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100"
                               placeholder="your@email.com (not required)">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Department</label>
                        <select name="department" class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 text-gray-600">
                            <option value="">— Select Department —</option>
                            @foreach($services as $s)
                            <option value="{{ $s->title }}" @selected(old('department')==$s->title)>{{ $s->icon }} {{ $s->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Doctor --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Preferred Doctor</label>
                    <select name="doctor_id" class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 text-gray-600">
                        <option value="">— Any available doctor —</option>
                        @foreach($doctors as $d)
                        <option value="{{ $d->id }}" @selected(old('doctor_id')==$d->id)>{{ $d->name }}{{ $d->specialty ? ' — '.$d->specialty : '' }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Date + Time --}}
                <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Preferred Date <span class="text-red-400">*</span>
                        </label>
                        <input type="date" name="preferred_date" required value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 @error('preferred_date') border-red-400 @enderror">
                        @error('preferred_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Preferred Time</label>
                        <select name="preferred_time" class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 text-gray-600">
                            <option value="">— Select time —</option>
                            @foreach(['08:00 AM','09:00 AM','10:00 AM','11:00 AM','12:00 PM','01:00 PM','02:00 PM','03:00 PM','04:00 PM','05:00 PM','06:00 PM'] as $t)
                            <option value="{{ $t }}" @selected(old('preferred_time')==$t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Additional notes --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Reason for Visit / Additional Notes
                        <span class="text-xs text-gray-400 font-normal ml-1">(optional)</span>
                    </label>
                    <textarea name="message" rows="3"
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 resize-none"
                              placeholder="Briefly describe your symptoms or reason for visiting...">{{ old('message') }}</textarea>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="btn-primary text-white w-full py-3.5 sm:py-4 rounded-xl font-bold text-sm sm:text-base flex items-center justify-center gap-2 sm:gap-3">
                    <i class="fas fa-calendar-check text-base sm:text-lg"></i> Submit Appointment Request
                </button>

                <p class="text-xs text-gray-400 text-center">
                    <i class="fas fa-info-circle mr-1"></i>
                    This is a request only. Your appointment is confirmed only after we contact you by phone.
                </p>
            </form>
        </div>

        {{-- Emergency note --}}
        <div class="mt-6 bg-red-50 border border-red-200 rounded-2xl p-4 flex items-start gap-3">
            <i class="fas fa-exclamation-triangle text-red-500 text-lg flex-shrink-0 mt-0.5"></i>
            <div class="text-sm text-red-700">
                <strong>Medical Emergency?</strong> Do not use this form.
                Go directly to our <strong>Emergency Unit</strong> (open 24/7) or call
                <a href="tel:{{ $settings['site_phone'] ?? '' }}" class="font-bold underline">{{ $settings['site_phone'] ?? 'the hospital' }}</a> immediately.
            </div>
        </div>

    </div>
</section>
@endsection
