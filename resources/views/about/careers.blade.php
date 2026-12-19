@extends('layouts.app')
@php $sep = $settings['site_title_separator'] ?? ' - '; @endphp

@section('title', 'Careers' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital'))

@section('content')

{{-- Banner --}}
<x-page-banner
    label="Join Our Team"
    title="Careers"
    subtitle="Build a meaningful career in healthcare at {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}"
>
</x-page-banner>

{{-- Why Join Us --}}
<section class="py-8 sm:py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
            <span class="section-badge"><i class="fas fa-users text-xs"></i> Why Work With Us</span>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-4">Why Join {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}?</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach([
                ['fas fa-heart',          'bg-red-50',    'text-red-500',    'Meaningful Work',     'Make a real difference in patient lives every day.'],
                ['fas fa-graduation-cap', 'bg-blue-50',   'text-blue-500',   'Growth & Learning',   'Continuous training and professional development.'],
                ['fas fa-users',          'bg-green-50',  'text-green-500',  'Supportive Team',     'Compassionate colleagues in a collaborative environment.'],
                ['fas fa-shield-alt',     'bg-purple-50', 'text-purple-500', 'Job Security',        'A stable, growing institution with long-term careers.'],
                ['fas fa-clock',          'bg-amber-50',  'text-amber-500',  'Work-Life Balance',   'Fair scheduling and supportive workplace policies.'],
                ['fas fa-medal',          'bg-cyan-50',   'text-cyan-500',   'Recognition',         'Your contributions are valued and celebrated.'],
            ] as [$icon,$bg,$col,$title,$desc])
            <div class="{{ $bg }} rounded-2xl p-5 card-hover border border-gray-100">
                <div class="w-11 h-11 bg-white rounded-xl shadow-sm flex items-center justify-center mb-4">
                    <i class="{{ $icon }} {{ $col }} text-lg"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-1 text-sm sm:text-base">{{ $title }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Current Vacancies --}}
<section class="py-8 sm:py-16 bg-gray-50" id="vacancies">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
            <span class="section-badge"><i class="fas fa-briefcase text-xs"></i> Open Positions</span>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-4">Current Vacancies</h2>
            <p class="text-gray-500 mt-2 max-w-xl mx-auto">
                {{ $vacancies->count() > 0 ? $vacancies->count() . ' position(s) currently open â€” apply below.' : 'No vacancies at the moment. Check back soon.' }}
            </p>
        </div>

        @if($vacancies->count())
        <div class="space-y-4 mb-6">
            @foreach($vacancies as $vacancy)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden"
                 id="vacancy-{{ $vacancy->id }}">
                {{-- Card header --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-5 sm:p-6">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h3 class="font-bold text-gray-900 text-base sm:text-lg">{{ $vacancy->title }}</h3>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $vacancy->type_badge_color }}">{{ $vacancy->type }}</span>
                            @if($vacancy->deadline && $vacancy->deadline->isPast())
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700">Expired</span>
                            @elseif($vacancy->deadline && $vacancy->deadline->diffInDays() <= 7)
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700">Closing soon</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                            <span class="flex items-center gap-1.5"><i class="fas fa-building text-xs text-primary-400"></i>{{ $vacancy->department }}</span>
                            <span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt text-xs text-primary-400"></i>{{ $vacancy->location }}</span>
                            @if($vacancy->vacancies_count > 1)
                            <span class="flex items-center gap-1.5"><i class="fas fa-users text-xs text-primary-400"></i>{{ $vacancy->vacancies_count }} positions</span>
                            @endif
                            @if($vacancy->deadline && !$vacancy->deadline->isPast())
                            <span class="flex items-center gap-1.5"><i class="fas fa-calendar text-xs text-primary-400"></i>Deadline: {{ $vacancy->deadline->format('M d, Y') }}</span>
                            @endif
                        </div>
                        <p class="text-gray-600 text-sm mt-2 leading-relaxed">{{ $vacancy->requirements }}</p>
                    </div>
                    <div class="flex gap-3 flex-shrink-0">
                        <button type="button"
                                onclick="toggleDetails('details-{{ $vacancy->id }}', this)"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2 transition">
                            <i class="fas fa-chevron-down text-xs transition-transform" id="chev-{{ $vacancy->id }}"></i> Details
                        </button>
                        <button type="button"
                                onclick="openApplyForm('{{ $vacancy->id }}','{{ addslashes($vacancy->title) }}','{{ addslashes($vacancy->department) }}')"
                                class="btn-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2">
                            <i class="fas fa-paper-plane"></i> Apply Now
                        </button>
                    </div>
                </div>

                {{-- Expandable details --}}
                <div id="details-{{ $vacancy->id }}" class="hidden border-t border-gray-100 bg-gray-50 px-5 sm:px-6 py-5">
                    <div class="grid md:grid-cols-2 gap-6">
                        @if($vacancy->responsibilities)
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm mb-3 flex items-center gap-2">
                                <i class="fas fa-tasks text-blue-500 text-xs"></i> Key Responsibilities
                            </h4>
                            <ul class="space-y-1.5">
                                @foreach(array_filter(explode("\n", $vacancy->responsibilities)) as $r)
                                <li class="flex items-start gap-2 text-sm text-gray-600">
                                    <i class="fas fa-check-circle text-blue-400 mt-0.5 flex-shrink-0 text-xs"></i>
                                    {{ ltrim($r, 'â€¢- ') }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @if($vacancy->qualifications)
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm mb-3 flex items-center gap-2">
                                <i class="fas fa-graduation-cap text-purple-500 text-xs"></i> Required Qualifications
                            </h4>
                            <ul class="space-y-1.5">
                                @foreach(array_filter(explode("\n", $vacancy->qualifications)) as $q)
                                <li class="flex items-start gap-2 text-sm text-gray-600">
                                    <i class="fas fa-star text-amber-400 mt-0.5 flex-shrink-0 text-xs"></i>
                                    {{ ltrim($q, 'â€¢- ') }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap gap-4 text-sm text-gray-500">
                        @if($vacancy->salary_range)
                        <span class="flex items-center gap-1.5"><i class="fas fa-money-bill-wave text-green-500 text-xs"></i>Salary: {{ $vacancy->salary_range }}</span>
                        @endif
                        <span class="flex items-center gap-1.5"><i class="fas fa-users text-blue-500 text-xs"></i>{{ $vacancy->vacancies_count }} position(s) available</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm">
            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-briefcase text-blue-400 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">No Vacancies Right Now</h3>
            <p class="text-gray-500 text-sm max-w-sm mx-auto">We currently have no open positions. Please check back later or send us your CV for future opportunities.</p>
        </div>
        @endif

        {{-- General / Speculative apply button --}}
        <div class="text-center mt-6">
            <p class="text-gray-500 text-sm mb-3">Don't see the right role? Send us a speculative application.</p>
            <button type="button"
                    onclick="openApplyForm('','General / Speculative Application','')"
                    class="bg-white border-2 border-primary-600 text-primary-600 hover:bg-blue-50 px-7 py-3 rounded-xl font-bold text-sm flex items-center gap-2 mx-auto transition">
                <i class="fas fa-envelope"></i> Submit General Application
            </button>
        </div>
    </div>
</section>

{{-- Application Form Modal --}}
<div id="applyModal"
     class="fixed inset-0 z-[200] flex items-center justify-center p-4 hidden"
     role="dialog" aria-modal="true">
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeApplyForm()"></div>

    {{-- Modal panel --}}
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto z-10">

        {{-- Header --}}
        <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between rounded-t-3xl z-10">
            <div>
                <h2 class="font-extrabold text-gray-900 text-lg" id="modalTitle">Apply for Position</h2>
                <p class="text-sm text-gray-500" id="modalSubtitle"></p>
            </div>
            <button onclick="closeApplyForm()" class="w-9 h-9 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Success message --}}
        @if(session('apply_success'))
        <div class="mx-6 mt-5 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl flex items-start gap-3 text-sm">
            <i class="fas fa-check-circle text-emerald-500 text-lg flex-shrink-0 mt-0.5"></i>
            <div>
                <div class="font-bold">Application Submitted!</div>
                <div class="mt-1">{{ session('apply_success') }}</div>
            </div>
        </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('careers.apply') }}" method="POST" class="p-6 space-y-5" id="applyForm">
            @csrf
            <input type="hidden" name="job_vacancy_id" id="vacancyId">
            <input type="hidden" name="department"     id="deptHidden">

            {{-- Position --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Position Applying For *</label>
                <input type="text" name="position" id="positionField" required
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 @error('position') border-red-400 @enderror"
                       placeholder="Job title">
                @error('position')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Name + Email --}}
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                    <input type="text" name="full_name" required value="{{ old('full_name') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 @error('full_name') border-red-400 @enderror"
                           placeholder="Your full name">
                    @error('full_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address *</label>
                    <input type="email" name="email" required value="{{ old('email') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 @error('email') border-red-400 @enderror"
                           placeholder="your@email.com">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Phone --}}
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                    <input type="tel" name="phone" required value="{{ old('phone') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 @error('phone') border-red-400 @enderror"
                           placeholder="+251 ...">
                    @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Availability <span class="text-gray-400 font-normal">(when can you start?)</span></label>
                    <input type="text" name="availability" value="{{ old('availability') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100"
                           placeholder="e.g. Immediately / 2 weeks">
                </div>
            </div>

            {{-- Education + Experience --}}
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Highest Qualification *</label>
                    <select name="education" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 text-gray-600 @error('education') border-red-400 @enderror">
                        <option value="">Select qualification</option>
                        @foreach(['Certificate','Diploma','Advanced Diploma','Bachelor\'s Degree (BSc / BA)','Postgraduate Diploma','Master\'s Degree','Doctorate (PhD / MD)','Professional Certification','Other'] as $q)
                        <option value="{{ $q }}" @selected(old('education') === $q)>{{ $q }}</option>
                        @endforeach
                    </select>
                    @error('education')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Years of Experience *</label>
                    <select name="experience" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 text-gray-600 @error('experience') border-red-400 @enderror">
                        <option value="">Select experience</option>
                        @foreach(['No experience (Fresh graduate)','Less than 1 year','1â€“2 years','3â€“5 years','6â€“10 years','10+ years'] as $e)
                        <option value="{{ $e }}" @selected(old('experience') === $e)>{{ $e }}</option>
                        @endforeach
                    </select>
                    @error('experience')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- CV URL --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    CV / Resume Link <span class="text-gray-400 font-normal">(Google Drive, Dropbox, LinkedIn, etc.)</span>
                </label>
                <input type="url" name="cv_url" value="{{ old('cv_url') }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 @error('cv_url') border-red-400 @enderror"
                       placeholder="https://drive.google.com/...">
                <p class="text-xs text-gray-400 mt-1">Share a public link to your CV. Make sure it is accessible.</p>
                @error('cv_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Cover Letter --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Cover Letter <span class="text-gray-400 font-normal">(optional but recommended)</span>
                </label>
                <textarea name="cover_letter" rows="4"
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 focus:ring-2 focus:ring-blue-100 resize-none"
                          placeholder="Tell us why you are the right person for this role...">{{ old('cover_letter') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="btn-primary text-white w-full py-4 rounded-xl font-bold text-base flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane"></i> Submit Application
            </button>

            <p class="text-xs text-gray-400 text-center">
                By submitting, you agree that your information will be used for recruitment purposes at {{ $settings['site_name'] ?? 'Semere Primary Hospital' }}.
            </p>
        </form>
    </div>
</div>

{{-- How to Apply --}}
<section class="py-8 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="bg-blue-50 rounded-3xl p-8 sm:p-10 border border-blue-100">
            <h3 class="text-xl font-extrabold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i> How the Application Process Works
            </h3>
            <div class="grid sm:grid-cols-4 gap-5">
                @foreach([
                    ['1','fas fa-search','Find a Role','Browse open positions above and choose one that matches your skills.'],
                    ['2','fas fa-file-alt','Apply Online','Click Apply Now and complete the form with your details and CV link.'],
                    ['3','fas fa-envelope','HR Review','Our HR team reviews all applications within 7â€“14 working days.'],
                    ['4','fas fa-phone','Interview','Shortlisted candidates are contacted for an interview.'],
                ] as [$step,$icon,$title,$desc])
                <div class="flex flex-col items-center text-center gap-2">
                    <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-black text-base">{{ $step }}</div>
                    <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="{{ $icon }} text-blue-600 text-sm"></i>
                    </div>
                    <h4 class="font-bold text-gray-900 text-sm">{{ $title }}</h4>
                    <p class="text-gray-500 text-xs leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>

            <div class="mt-6 pt-5 border-t border-blue-100 flex flex-wrap gap-3 items-center justify-between">
                <p class="text-sm text-gray-600">
                    <i class="fas fa-envelope text-blue-500 mr-1"></i>
                    Questions? Email us at
                    <a href="mailto:{{ $settings['site_email'] ?? 'info@semerehospital.com' }}"
                       class="text-primary-600 font-semibold hover:underline">
                        {{ $settings['site_email'] ?? 'info@semerehospital.com' }}
                    </a>
                </p>
                <a href="tel:{{ $settings['site_phone'] ?? '' }}"
                   class="btn-primary text-white px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                    <i class="fas fa-phone"></i> {{ $settings['site_phone'] ?? 'Call Us' }}
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// â”€â”€ Open / close modal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function openApplyForm(vacancyId, title, dept) {
    document.getElementById('vacancyId').value    = vacancyId;
    document.getElementById('positionField').value = title;
    document.getElementById('deptHidden').value    = dept;
    document.getElementById('modalTitle').textContent    = title ? 'Apply: ' + title : 'Submit General Application';
    document.getElementById('modalSubtitle').textContent = dept  ? dept              : 'Speculative / general application';
    document.getElementById('applyModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeApplyForm() {
    document.getElementById('applyModal').classList.add('hidden');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeApplyForm();
});

// â”€â”€ Toggle vacancy details â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function toggleDetails(id, btn) {
    const el   = document.getElementById(id);
    const chev = document.getElementById('chev-' + id.replace('details-',''));
    const open = !el.classList.contains('hidden');
    el.classList.toggle('hidden', open);
    chev.style.transform = open ? '' : 'rotate(180deg)';
    btn.classList.toggle('bg-blue-50', !open);
    btn.classList.toggle('text-blue-700', !open);
}

// â”€â”€ Auto-open modal if there were validation errors â”€â”€â”€
@if($errors->any())
(function() {
    var pos = "{{ old('position','') }}";
    var vac = "{{ old('job_vacancy_id','') }}";
    openApplyForm(vac, pos, "{{ old('department','') }}");
})();
@endif

// â”€â”€ Auto-open if success (show then close after 5s) â”€â”€
@if(session('apply_success'))
(function() {
    document.getElementById('applyModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
})();
@endif
</script>
@endpush




