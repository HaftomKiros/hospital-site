@extends('layouts.admin')
@section('title', 'Appointments')
@section('page-title', 'Appointments')
@section('page-subtitle', 'View and manage all patient appointments')

@section('content')

{{-- Filter tabs --}}
<div class="flex flex-wrap gap-2 mt-5 mb-4">
    @foreach([''=> 'All', 'pending'=>'Pending', 'confirmed'=>'Confirmed', 'completed'=>'Completed', 'cancelled'=>'Cancelled'] as $val=>$lbl)
    @php
        $counts = [''=>\App\Models\Appointment::count(),'pending'=>\App\Models\Appointment::where('status','pending')->count(),'confirmed'=>\App\Models\Appointment::where('status','confirmed')->count(),'completed'=>\App\Models\Appointment::where('status','completed')->count(),'cancelled'=>\App\Models\Appointment::where('status','cancelled')->count()];
        $active = request('status','') === $val;
        $colors = [''=> 'slate', 'pending'=>'amber', 'confirmed'=>'emerald', 'completed'=>'blue', 'cancelled'=>'red'];
        $col = $colors[$val];
    @endphp
    <a href="{{ route('admin.appointments.index', $val ? ['status'=>$val] : []) }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition
              {{ $active ? "bg-{$col}-600 text-white shadow-sm" : "bg-white text-slate-600 hover:bg-slate-50 border border-slate-200" }}">
        {{ $lbl }}
        <span class="text-xs {{ $active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }} px-1.5 py-0.5 rounded-full font-bold">
            {{ $counts[$val] }}
        </span>
    </a>
    @endforeach
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead><tr>
                <th>Patient</th>
                <th class="hidden md:table-cell">Doctor</th>
                <th>Date & Time</th>
                <th class="hidden lg:table-cell">Department</th>
                <th>Status</th>
                <th>Actions</th>
            </tr></thead>
            <tbody>
                @forelse($appointments as $appt)
                @php
                    $sc = ['pending'=>['bg-amber-100','text-amber-700'],'confirmed'=>['bg-emerald-100','text-emerald-700'],'cancelled'=>['bg-red-100','text-red-700'],'completed'=>['bg-blue-100','text-blue-700']][$appt->status]??['bg-slate-100','text-slate-500'];
                @endphp
                <tr>
                    <td>
                        <div class="font-semibold text-slate-800 text-sm">{{ $appt->patient_name }}</div>
                        <div class="text-xs text-slate-400">{{ $appt->phone }}</div>
                        <div class="text-xs text-slate-400">{{ $appt->email }}</div>
                    </td>
                    <td class="hidden md:table-cell text-slate-600 text-sm">{{ $appt->doctor?->name ?? '— Any —' }}</td>
                    <td>
                        <div class="font-medium text-slate-800 text-sm">{{ $appt->preferred_date->format('M d, Y') }}</div>
                        <div class="text-xs text-slate-400">{{ $appt->preferred_time ?? '—' }}</div>
                    </td>
                    <td class="hidden lg:table-cell text-slate-500 text-sm">{{ $appt->department ?? '—' }}</td>
                    <td>
                        <span class="status-badge {{ $sc[0] }} {{ $sc[1] }} capitalize">
                            {{ $appt->status }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-1.5 flex-wrap">
                            <a href="{{ route('admin.appointments.show', $appt) }}" class="btn btn-ghost btn-sm">
                                <i class="fas fa-eye text-slate-500"></i>
                            </a>
                            @if($appt->status === 'pending')
                            <form action="{{ route('admin.appointments.status', $appt) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-success btn-sm" title="Confirm">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif
                            @if(in_array($appt->status, ['pending','confirmed']))
                            <form action="{{ route('admin.appointments.status', $appt) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-sm" style="background:#0ea5e9;color:#fff;" title="Complete">
                                    <i class="fas fa-check-double"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.appointments.status', $appt) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-warning btn-sm" title="Cancel">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('admin.appointments.destroy', $appt) }}" method="POST"
                                  onsubmit="return confirm('Delete this appointment?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">
                    <div class="text-center py-16 text-slate-400">
                        <i class="fas fa-calendar-times text-4xl mb-3 opacity-20"></i>
                        <p class="text-sm font-medium">No appointments found</p>
                        @if(request('status'))
                        <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost btn-sm mt-3 inline-flex">
                            <i class="fas fa-times"></i> Clear filter
                        </a>
                        @endif
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
