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
        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-gray-100">
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 p-4 sm:p-5 rounded-xl mb-6 sm:mb-8 flex items-center gap-3 text-sm sm:text-base">
                <i class="fas fa-check-circle text-green-500 text-lg sm:text-xl flex-shrink-0"></i>
                <div>
                    <div class="font-bold">{{ __('site.appointment_booked') }}</div>
                    <div class="text-sm mt-1">{{ session('success') }}</div>
                </div>
            </div>
            @endif
            <form action="{{ route('appointment.store') }}" method="POST" class="space-y-5 sm:space-y-6">
                @csrf
                {{-- Honeypot - hidden from humans, bots fill these --}}
                <div style="display:none;" aria-hidden="true">
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
                    <input type="text" name="phone_confirm" value="" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="_form_time" value="{{ time() }}">
                <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.patient_name') }} *</label>
                        <input type="text" name="patient_name" required value="{{ old('patient_name') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 @error('patient_name') border-red-400 @enderror"
                               placeholder="{{ __('site.full_name') }}">
                        @error('patient_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.email_address') }} *</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100"
                               placeholder="your@email.com">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.phone_number') }} *</label>
                        <input type="tel" name="phone" required value="{{ old('phone') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100"
                               placeholder="+251 911 000 000">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.department') }}</label>
                        <select name="department" class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 text-gray-600">
                            <option value="">{{ __('site.select_department') }}</option>
                            @foreach($services as $s)<option value="{{ $s->title }}" @selected(old('department')==$s->title)>{{ $s->icon }} {{ $s->title }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.preferred_doctor') }}</label>
                    <select name="doctor_id" class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 text-gray-600">
                        <option value="">{{ __('site.any_doctor') }}</option>
                        @foreach($doctors as $d)<option value="{{ $d->id }}" @selected(old('doctor_id')==$d->id)>{{ $d->name }} "” {{ $d->specialty }}{{ $d->is_available ? '' : ' ('.__('site.busy').')' }}</option>@endforeach
                    </select>
                </div>
                <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.preferred_date') }} *</label>
                        <input type="date" name="preferred_date" required value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.preferred_time') }}</label>
                        <select name="preferred_time" class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 text-gray-600">
                            <option value="">{{ __('site.select_time') }}</option>
                            @foreach(['08:00 AM','09:00 AM','10:00 AM','11:00 AM','12:00 PM','01:00 PM','02:00 PM','03:00 PM','04:00 PM','05:00 PM','06:00 PM'] as $t)
                            <option value="{{ $t }}" @selected(old('preferred_time')==$t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('site.additional_notes') }}</label>
                    <textarea name="message" rows="4"
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 sm:py-3.5 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-green-100 resize-none"
                              placeholder="...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn-primary text-white w-full py-3.5 sm:py-4 rounded-xl font-bold text-sm sm:text-base flex items-center justify-center gap-2 sm:gap-3">
                    <i class="fas fa-calendar-check text-base sm:text-lg"></i> {{ __('site.confirm_appointment') }}
                </button>
            </form>
        </div>
    </div>
</section>
@endsection




