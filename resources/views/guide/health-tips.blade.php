@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Health Tips' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

<x-page-banner
    label="Patient Guide"
    title="Health Tips"
    subtitle="Practical advice to help you and your family stay healthy"
>
</x-page-banner>

<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        {{-- Featured tip --}}
        <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-3xl p-8 sm:p-10 text-white mb-12 flex flex-col md:flex-row items-center gap-8">
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-heartbeat text-4xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-extrabold mb-2">Your Health Is Your Greatest Wealth</h2>
                <p class="text-blue-100 leading-relaxed">Small daily habits make the biggest difference. Exercise regularly, eat balanced meals, drink enough water, and visit your doctor for routine check-ups "” even when you feel well. Prevention is always better than cure.</p>
            </div>
        </div>

        {{-- Tip categories --}}
        <div class="grid sm:grid-cols-2 gap-8">

            @foreach([
                ['fas fa-apple-alt','text-green-500','bg-green-50','Nutrition & Diet',[
                    'Eat plenty of fruits, vegetables and whole grains every day.',
                    'Limit sugar, salt, and processed foods.',
                    'Drink 8 glasses of water daily.',
                    'Eat smaller meals more frequently rather than large portions.',
                    'Breastfeed babies exclusively for the first 6 months.',
                ]],
                ['fas fa-running','text-primary-600','bg-green-50','Physical Activity',[
                    'Aim for at least 30 minutes of moderate exercise most days.',
                    'Walking is one of the best and most accessible exercises.',
                    'Stretching and flexibility exercises prevent injuries.',
                    'Children need at least 60 minutes of physical activity daily.',
                    'Avoid sitting for long periods "” take breaks to move around.',
                ]],
                ['fas fa-brain','text-purple-500','bg-purple-50','Mental Health',[
                    'Talk to someone you trust when you feel stressed or overwhelmed.',
                    'Get 7"“8 hours of quality sleep every night.',
                    'Practice deep breathing or meditation to reduce stress.',
                    'Maintain social connections with family and friends.',
                    'Seek professional help if you feel persistently sad or anxious.',
                ]],
                ['fas fa-shield-virus','text-amber-500','bg-amber-50','Disease Prevention',[
                    'Wash your hands frequently with soap and water.',
                    'Keep all vaccinations up to date for yourself and your children.',
                    'Use mosquito nets and repellents to prevent malaria.',
                    'Cover your mouth and nose when coughing or sneezing.',
                    'Get regular health screenings for blood pressure, blood sugar and cholesterol.',
                ]],
                ['fas fa-baby','text-pink-500','bg-pink-50','Maternal & Child Health',[
                    'Attend all antenatal clinic appointments during pregnancy.',
                    'Take folic acid before and during early pregnancy.',
                    'Ensure children receive all recommended vaccinations.',
                    'Monitor your child\'s growth through regular clinic visits.',
                    'Seek medical attention immediately for fever in young children.',
                ]],
                ['fas fa-tooth','text-cyan-500','bg-cyan-50','Oral Health',[
                    'Brush teeth at least twice a day with fluoride toothpaste.',
                    'Floss daily to remove plaque between teeth.',
                    'Limit sugary drinks and snacks.',
                    'Visit a dentist for a check-up at least once a year.',
                    'Children\'s dental care starts as soon as the first tooth appears.',
                ]],
            ] as [$icon,$col,$bg,$category,$tips])
            <div class="{{ $bg }} rounded-2xl p-6 border border-gray-100 card-hover">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                        <i class="{{ $icon }} {{ $col }} text-lg"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-base sm:text-lg">{{ $category }}</h3>
                </div>
                <ul class="space-y-2.5">
                    @foreach($tips as $tip)
                    <li class="flex items-start gap-2.5 text-sm text-gray-600">
                        <i class="fas fa-check-circle {{ $col }} mt-0.5 flex-shrink-0 text-xs"></i>
                        <span>{{ $tip }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach

        </div>

        {{-- Emergency signs --}}
        <div class="mt-12 bg-red-50 border border-red-200 rounded-3xl p-8">
            <div class="flex items-start gap-4 mb-5">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-red-800">Warning Signs "” Seek Emergency Care Immediately</h3>
                    <p class="text-red-600 text-sm mt-1">Go to the emergency department or call us if you or someone you know experiences any of these:</p>
                </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach(['Chest pain or difficulty breathing','Sudden severe headache or confusion','Heavy uncontrolled bleeding','Loss of consciousness or seizures','High fever with stiff neck','Severe burns or poisoning','Stroke symptoms (face drooping, arm weakness, speech difficulty)','Severe allergic reaction (swelling of throat or face)'] as $sign)
                <div class="flex items-start gap-2 text-sm text-red-700">
                    <i class="fas fa-times-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                    <span>{{ $sign }}</span>
                </div>
                @endforeach
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="tel:{{ $settings['site_phone'] ?? '' }}" class="btn-primary text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2">
                    <i class="fas fa-phone"></i> Call Emergency: {{ $settings['site_phone'] ?? '' }}
                </a>
                <a href="{{ route('contact') }}" class="bg-red-100 hover:bg-red-200 text-red-700 px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition">
                    <i class="fas fa-map-marker-alt"></i> Find Us
                </a>
            </div>
        </div>

    </div>
</section>

@endsection





