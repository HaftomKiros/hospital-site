@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Patient Rights' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="Patient Guide"
    title="Patient Rights & Responsibilities"
    subtitle="We are committed to treating every patient with dignity, respect and transparency"
>
</x-page-banner>

<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        {{-- Intro --}}
        <div class="bg-green-50 rounded-3xl p-8 border border-blue-100 mb-12 flex flex-col md:flex-row items-start gap-6">
            <div class="w-16 h-16 bg-primary-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-balance-scale text-white text-2xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-extrabold text-gray-900 mb-2">Our Commitment to You</h2>
                <p class="text-gray-600 leading-relaxed">
                    At {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}, we believe that informed, empowered patients receive better care. This document outlines your rights as a patient and the responsibilities we ask of you so that we can provide the best possible service to everyone.
                </p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-12">

            {{-- Rights --}}
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shield-alt text-green-600 text-base"></i>
                    </div>
                    <h2 class="text-xl font-extrabold text-gray-900">Your Rights as a Patient</h2>
                </div>
                <div class="space-y-4">
                    @foreach([
                        ['fas fa-user-shield','Right to Respectful Care','You have the right to receive care that is compassionate, respectful and considerate of your personal dignity, regardless of your age, gender, ethnicity, religion or financial status.'],
                        ['fas fa-info-circle','Right to Information','You have the right to receive complete, accurate and understandable information about your diagnosis, treatment options, and expected outcomes.'],
                        ['fas fa-hand-paper','Right to Consent','You have the right to give or withhold informed consent before any procedure, test or treatment is carried out.'],
                        ['fas fa-lock','Right to Privacy & Confidentiality','Your medical information is confidential. It will only be shared with your care team or when required by law.'],
                        ['fas fa-comments','Right to Ask Questions','You have the right to ask questions about your care at any time and to receive honest, clear answers.'],
                        ['fas fa-exchange-alt','Right to a Second Opinion','You have the right to seek a second medical opinion at any time.'],
                        ['fas fa-file-alt','Right to Your Records','You have the right to access your medical records upon request.'],
                        ['fas fa-comment-alt','Right to Make a Complaint','You have the right to raise concerns or make a formal complaint without it affecting your care.'],
                    ] as [$icon,$title,$desc])
                    <div class="flex items-start gap-4 p-4 bg-green-50 rounded-xl border border-green-100">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="{{ $icon }} text-green-600 text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $title }}</h3>
                            <p class="text-gray-500 text-xs mt-1 leading-relaxed">{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Responsibilities --}}
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hands-helping text-primary-600 text-base"></i>
                    </div>
                    <h2 class="text-xl font-extrabold text-gray-900">Your Responsibilities</h2>
                </div>
                <div class="space-y-4">
                    @foreach([
                        ['fas fa-info','Provide Accurate Information','Share complete and honest information about your health, medications, allergies and past medical history with your healthcare team.'],
                        ['fas fa-clipboard-check','Follow the Treatment Plan','Follow the advice and treatment plan agreed with your doctor, and inform staff if you have concerns or difficulties doing so.'],
                        ['fas fa-calendar-check','Keep Appointments','Attend scheduled appointments on time, and notify us as soon as possible if you need to cancel or reschedule.'],
                        ['fas fa-users','Respect Others','Treat all hospital staff, other patients and visitors with courtesy and respect. Aggressive or abusive behaviour will not be tolerated.'],
                        ['fas fa-smoking-ban','Follow Hospital Rules','Respect hospital policies, including no-smoking rules, visiting hours, and infection control measures.'],
                        ['fas fa-credit-card','Meet Financial Obligations','Take responsibility for settling your bills and informing us promptly if you have any financial difficulties.'],
                        ['fas fa-question','Ask When Unsure','If you do not understand something about your care, please ask. Never leave the hospital confused about your treatment.'],
                        ['fas fa-sign-out-alt','Formal Discharge','Do not leave the hospital against medical advice without first discussing it with your doctor.'],
                    ] as [$icon,$title,$desc])
                    <div class="flex items-start gap-4 p-4 bg-green-50 rounded-xl border border-blue-100">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="{{ $icon }} text-primary-600 text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $title }}</h3>
                            <p class="text-gray-500 text-xs mt-1 leading-relaxed">{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Complaints --}}
        <div class="bg-amber-50 rounded-3xl p-8 border border-amber-100">
            <h2 class="text-xl font-extrabold text-gray-900 mb-5 flex items-center gap-3">
                <span class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center"><i class="fas fa-comment-dots text-amber-600 text-sm"></i></span>
                How to Make a Complaint or Give Feedback
            </h2>
            <div class="grid sm:grid-cols-3 gap-5 mb-5">
                @foreach([
                    ['fas fa-comment','Speak to Your Nurse','For immediate concerns, speak to the nurse or doctor caring for you.'],
                    ['fas fa-envelope','Write to Us','Submit written feedback or complaints through our contact form or by letter to the administration office.'],
                    ['fas fa-phone','Call Our Office','Reach our patient services team directly on ' . ($settings['site_phone'] ?? 'our phone number') . '.'],
                ] as [$icon,$title,$desc])
                <div class="flex flex-col items-center text-center gap-2 p-4 bg-white rounded-2xl border border-amber-100">
                    <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                        <i class="{{ $icon }} text-amber-600 text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">{{ $title }}</h3>
                    <p class="text-gray-500 text-xs">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
            <p class="text-sm text-gray-600 text-center">All complaints are treated confidentially and will be responded to within <strong>7 working days</strong>. Making a complaint will not affect the quality of care you receive.</p>
        </div>

        {{-- CTA --}}
        <div class="mt-10 text-center">
            <a href="{{ route('contact') }}" class="btn-primary text-white px-8 py-3.5 rounded-xl font-bold inline-flex items-center gap-2">
                <i class="fas fa-envelope"></i> Contact Patient Services
            </a>
        </div>

    </div>
</section>

@endsection





