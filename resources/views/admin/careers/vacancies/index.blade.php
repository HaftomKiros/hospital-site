@extends('layouts.admin')
@section('title','Job Vacancies')
@section('page-title','Job Vacancies')
@section('page-subtitle','Manage open positions at Semere Primary Hospital')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-4">
    <div class="flex gap-3">
        <a href="{{ route('admin.applications.index') }}" class="btn btn-ghost btn-sm">
            <i class="fas fa-file-alt text-blue-500"></i>
            View Applications
            @php $newApps = \App\Models\JobApplication::where('is_read',false)->count(); @endphp
            @if($newApps)
            <span class="ml-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $newApps }}</span>
            @endif
        </a>
    </div>
    <a href="{{ route('admin.vacancies.create') }}" class="btn btn-primary btn-md">
        <i class="fas fa-plus"></i> Add Vacancy
    </a>
</div>

<div class="admin-card overflow-hidden">
    <table class="w-full admin-table">
        <thead><tr>
            <th>Position</th>
            <th>Department</th>
            <th>Type</th>
            <th class="hidden md:table-cell">Deadline</th>
            <th class="hidden lg:table-cell">Slots</th>
            <th>Applications</th>
            <th>Status</th>
            <th>Actions</th>
        </tr></thead>
        <tbody>
            @forelse($vacancies as $v)
            <tr>
                <td>
                    <div class="font-semibold text-slate-800">{{ $v->title }}</div>
                    <div class="text-xs text-slate-400">{{ $v->location }}</div>
                </td>
                <td class="text-slate-600 text-sm">{{ $v->department }}</td>
                <td>
                    <span class="status-badge {{ $v->type_badge_color }}">{{ $v->type }}</span>
                </td>
                <td class="hidden md:table-cell text-sm text-slate-600">
                    @if($v->deadline)
                        {{ $v->deadline->format('M d, Y') }}
                        @if($v->deadline->isPast())
                        <span class="ml-1 text-xs text-red-500 font-semibold">(Expired)</span>
                        @elseif($v->deadline->diffInDays() <= 7)
                        <span class="ml-1 text-xs text-amber-500 font-semibold">(Soon)</span>
                        @endif
                    @else
                        <span class="text-slate-400">Open</span>
                    @endif
                </td>
                <td class="hidden lg:table-cell text-center">
                    <span class="text-slate-700 font-bold">{{ $v->vacancies_count }}</span>
                </td>
                <td class="text-center">
                    <a href="{{ route('admin.applications.index', ['position' => $v->title]) }}"
                       class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-2.5 py-1 rounded-lg text-xs font-semibold transition">
                        <i class="fas fa-users text-[10px]"></i>
                        {{ $v->applications->count() }}
                    </a>
                </td>
                <td>
                    @if($v->is_active)
                    <span class="status-badge bg-emerald-100 text-emerald-700"><i class="fas fa-circle text-[6px]"></i> Active</span>
                    @else
                    <span class="status-badge bg-slate-100 text-slate-500"><i class="fas fa-circle text-[6px]"></i> Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.vacancies.edit', $v) }}" class="btn btn-ghost btn-sm">
                            <i class="fas fa-edit text-blue-500"></i> Edit
                        </a>
                        <form action="{{ route('admin.vacancies.destroy', $v) }}" method="POST"
                              onsubmit="return confirm('Delete «{{ $v->title }}»?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8">
                <div class="text-center py-16 text-slate-400">
                    <i class="fas fa-briefcase text-4xl mb-3 opacity-20"></i>
                    <p class="text-sm font-medium">No vacancies yet</p>
                    <a href="{{ route('admin.vacancies.create') }}" class="btn btn-primary btn-sm mt-4 inline-flex">
                        <i class="fas fa-plus"></i> Add First Vacancy
                    </a>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
