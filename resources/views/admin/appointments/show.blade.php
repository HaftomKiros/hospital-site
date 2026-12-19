@extends('layouts.admin')
@section('title', 'Appointment #' . $appointment->id)
@section('page-title', 'Appointment Details')
@section('page-subtitle', 'Patient: ' . $appointment->patient_name)

@section('content')
<div class="flex flex-wrap gap-3 mt-5 mb-4">
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Appointments
    </a>
    <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST"
          onsubmit="return confirm('Delete this appointment permanently?')" class="ml-auto">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash-alt"></i> Delete Appointment
        </button>
    </form>
</div>

<div class="max-w-3xl space-y-5">

    {{-- Status card --}}
    @php
        $sc = ['pending'=>['bg-amber-100','text-amber-700','border-amber-200'],'confirmed'=>['bg-emerald-100','text-emerald-700','border-emerald-200'],'cancelled'=>['bg-red-100','text-red-700','border-red-200'],'completed'=>['bg-blue-100','text-blue-700','border-blue-200']][$appointment->status]??['bg-slate-100','text-slate-600','border-slate-200'];
    @endphp
    <div class="admin-card p-6">
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $appointment->patient_name }}</h2>
                <p class="text-slate-500 text-sm mt-1">{{ $appointment->email }}</p>
                <p class="text-slate-400 text-sm">{{ $appointment->phone }}</p>
            </div>
            <span class="status-badge {{ $sc[0] }} {{ $sc[1] }} border {{ $sc[2] }} text-sm px-4 py-2 capitalize">
                {{ $appointment->status }}
            </span>
        </div>
    </div>

    {{-- Details --}}
    <div class="admin-card p-6">
        <h3 class="font-bold text-slate-700 mb-4 text-sm flex items-center gap-2">
            <i class="fas fa-info-circle text-blue-500"></i> Appointment Details
        </h3>
        <div class="grid sm:grid-cols-2 gap-4">
            @foreach([
                ['fas fa-stethoscope', 'text-blue-500',   'Department',   $appointment->department ?? 'Not specified'],
                ['fas fa-user-md',     'text-emerald-500','Doctor',        $appointment->doctor?->name ?? 'Any Available'],
                ['fas fa-calendar',    'text-purple-500', 'Preferred Date',$appointment->preferred_date->format('l, F d, Y')],
                ['fas fa-clock',       'text-amber-500',  'Preferred Time',$appointment->preferred_time ?? 'Not specified'],
                ['fas fa-calendar-plus','text-slate-400', 'Booked On',     $appointment->created_at->format('M d, Y — H:i')],
                ['fas fa-hashtag',     'text-slate-400',  'Appointment ID','#'.$appointment->id],
            ] as [$icon,$icol,$label,$val])
            <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl">
                <div class="w-9 h-9 bg-white rounded-xl border border-slate-100 flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="{{ $icon }} {{ $icol }} text-sm"></i>
                </div>
                <div>
                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wide">{{ $label }}</div>
                    <div class="font-semibold text-slate-800 mt-0.5 text-sm">{{ $val }}</div>
                </div>
            </div>
            @endforeach
        </div>

        @if($appointment->message)
        <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-xl">
            <div class="text-xs text-blue-600 font-bold uppercase tracking-wide mb-2">Patient Notes</div>
            <p class="text-slate-700 text-sm leading-relaxed">{{ $appointment->message }}</p>
        </div>
        @endif
    </div>

    {{-- Update Status --}}
    <div class="admin-card p-6">
        <h3 class="font-bold text-slate-700 mb-4 text-sm flex items-center gap-2">
            <i class="fas fa-sync text-blue-500"></i> Update Status
        </h3>
        <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST">
            @csrf @method('PATCH')
            <div class="flex flex-wrap gap-3 items-center">
                <select name="status"
                        class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 bg-white">
                    @foreach(['pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $val=>$lbl)
                    <option value="{{ $val }}" @selected($appointment->status === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fas fa-save"></i> Save Status
                </button>

                {{-- Quick action buttons --}}
                @if($appointment->status === 'pending')
                <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST" class="inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn btn-success btn-md">
                        <i class="fas fa-check"></i> Confirm Appointment
                    </button>
                </form>
                @endif

                @if($appointment->status === 'confirmed')
                <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST" class="inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="btn btn-md" style="background:#0ea5e9;color:#fff;">
                        <i class="fas fa-check-double"></i> Mark Completed
                    </button>
                </form>
                @endif
            </div>
        </form>
    </div>

</div>
@endsection
