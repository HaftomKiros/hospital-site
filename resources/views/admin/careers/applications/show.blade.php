@extends('layouts.admin')
@section('title','Application — ' . $application->full_name)
@section('page-title','Application Details')
@section('page-subtitle','From: ' . $application->full_name . ' — ' . $application->position)

@section('content')
<div class="flex flex-wrap gap-3 mt-5 mb-4">
    <a href="{{ route('admin.applications.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Applications
    </a>
    <a href="mailto:{{ $application->email }}?subject=Re: Your Application for {{ $application->position }}"
       class="btn btn-primary btn-sm">
        <i class="fas fa-reply"></i> Reply by Email
    </a>
    <form action="{{ route('admin.applications.destroy', $application) }}" method="POST"
          onsubmit="return confirm('Delete this application permanently?')" class="ml-auto">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash-alt"></i> Delete
        </button>
    </form>
</div>

<div class="max-w-4xl grid lg:grid-cols-3 gap-5">

    {{-- Left: Applicant Info --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Header card --}}
        <div class="admin-card p-6">
            @php [$badgeCls,$badgeLbl] = $application->status_badge; @endphp
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-2xl font-black">{{ strtoupper(substr($application->full_name,0,1)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">{{ $application->full_name }}</h2>
                        <p class="text-blue-600 font-medium text-sm">{{ $application->position }}</p>
                        <p class="text-slate-400 text-xs">{{ $application->department }}</p>
                    </div>
                </div>
                <span class="status-badge {{ $badgeCls }} text-sm px-4 py-2">{{ $badgeLbl }}</span>
            </div>
        </div>

        {{-- Contact + Details --}}
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-700 text-sm mb-4 flex items-center gap-2">
                <i class="fas fa-user text-blue-500"></i> Applicant Details
            </h3>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach([
                    ['fas fa-envelope','text-blue-500',  'Email',       $application->email],
                    ['fas fa-phone',   'text-green-500', 'Phone',       $application->phone],
                    ['fas fa-graduation-cap','text-purple-500','Education', $application->education],
                    ['fas fa-briefcase','text-amber-500','Experience',  $application->experience],
                    ['fas fa-calendar','text-slate-400', 'Availability',$application->availability ?? 'Not specified'],
                    ['fas fa-clock',   'text-slate-400', 'Applied On',  $application->created_at->format('M d, Y — H:i')],
                ] as [$icon,$col,$label,$val])
                <div class="flex items-start gap-3 p-3 bg-slate-50 rounded-xl">
                    <div class="w-8 h-8 bg-white rounded-lg border border-slate-100 flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="{{ $icon }} {{ $col }} text-xs"></i>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">{{ $label }}</div>
                        <div class="text-sm font-semibold text-slate-800 mt-0.5">{{ $val }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CV Link --}}
        @if($application->cv_url)
        <div class="admin-card p-5 flex items-center gap-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-file-pdf text-blue-600 text-lg"></i>
            </div>
            <div class="flex-1">
                <div class="font-semibold text-slate-800 text-sm">CV / Resume</div>
                <div class="text-xs text-slate-400 truncate">{{ $application->cv_url }}</div>
            </div>
            <a href="{{ $application->cv_url }}" target="_blank"
               class="btn btn-primary btn-sm flex-shrink-0">
                <i class="fas fa-external-link-alt"></i> Open CV
            </a>
        </div>
        @endif

        {{-- Cover Letter --}}
        @if($application->cover_letter)
        <div class="admin-card p-6">
            <h3 class="font-bold text-slate-700 text-sm mb-3 flex items-center gap-2">
                <i class="fas fa-comment-alt text-blue-500"></i> Cover Letter
            </h3>
            <div class="bg-slate-50 rounded-xl p-5 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $application->cover_letter }}</div>
        </div>
        @endif

    </div>

    {{-- Right: Status + Notes --}}
    <div class="space-y-5">

        {{-- Update Status --}}
        <div class="admin-card p-5">
            <h3 class="font-bold text-slate-700 text-sm mb-4 flex items-center gap-2">
                <i class="fas fa-sync text-blue-500"></i> Update Status
            </h3>
            <form action="{{ route('admin.applications.status', $application) }}" method="POST" class="space-y-3">
                @csrf @method('PATCH')
                <select name="status"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-blue-500 bg-white">
                    @foreach(['new'=>'New','reviewed'=>'Reviewed','shortlisted'=>'Shortlisted','hired'=>'Hired','rejected'=>'Rejected'] as $val=>$lbl)
                    <option value="{{ $val }}" @selected($application->status === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
                <textarea name="notes" rows="3" placeholder="Internal HR notes (not visible to applicant)..."
                          class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ $application->notes }}</textarea>
                <button type="submit" class="btn btn-primary btn-md w-full justify-center">
                    <i class="fas fa-save"></i> Save Status
                </button>
            </form>
        </div>

        {{-- Quick actions --}}
        <div class="admin-card p-5 space-y-2">
            <h3 class="font-bold text-slate-700 text-sm mb-3">Quick Actions</h3>
            @foreach([
                ['shortlisted','bg-emerald-600 hover:bg-emerald-700','fas fa-check','Shortlist Applicant'],
                ['hired',      'bg-blue-600 hover:bg-blue-700',     'fas fa-user-check','Mark as Hired'],
                ['rejected',   'bg-red-600 hover:bg-red-700',       'fas fa-times','Reject Application'],
            ] as [$st,$bg,$icon,$label])
            @if($application->status !== $st)
            <form action="{{ route('admin.applications.status', $application) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $st }}">
                <button type="submit"
                        class="w-full {{ $bg }} text-white py-2.5 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition">
                    <i class="{{ $icon }}"></i> {{ $label }}
                </button>
            </form>
            @endif
            @endforeach

            <a href="mailto:{{ $application->email }}?subject=Re: Your Application for {{ urlencode($application->position) }}"
               class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 py-2.5 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition">
                <i class="fas fa-envelope"></i> Send Email
            </a>
        </div>

        {{-- Vacancy info --}}
        @if($application->vacancy)
        <div class="admin-card p-5">
            <h3 class="font-bold text-slate-700 text-sm mb-3">Linked Vacancy</h3>
            <div class="text-sm text-slate-600">
                <div class="font-semibold text-slate-800">{{ $application->vacancy->title }}</div>
                <div class="text-xs text-slate-400 mt-1">{{ $application->vacancy->department }}</div>
                <span class="status-badge {{ $application->vacancy->type_badge_color }} mt-2">{{ $application->vacancy->type }}</span>
            </div>
            <a href="{{ route('admin.vacancies.edit', $application->vacancy) }}"
               class="btn btn-ghost btn-sm mt-3 w-full justify-center">
                <i class="fas fa-external-link-alt text-blue-500"></i> View Vacancy
            </a>
        </div>
        @endif

    </div>
</div>
@endsection
