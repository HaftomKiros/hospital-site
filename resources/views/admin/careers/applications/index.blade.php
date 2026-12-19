@extends('layouts.admin')
@section('title','Job Applications')
@section('page-title','Job Applications')
@section('page-subtitle','All applications submitted through the careers page')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-4">
    <div class="flex flex-wrap gap-2">
        {{-- Status filter tabs --}}
        @foreach([''=> 'All', 'new'=>'New', 'reviewed'=>'Reviewed', 'shortlisted'=>'Shortlisted', 'hired'=>'Hired', 'rejected'=>'Rejected'] as $val=>$lbl)
        @php
            $counts = [
                ''           => \App\Models\JobApplication::count(),
                'new'        => \App\Models\JobApplication::where('status','new')->count(),
                'reviewed'   => \App\Models\JobApplication::where('status','reviewed')->count(),
                'shortlisted'=> \App\Models\JobApplication::where('status','shortlisted')->count(),
                'hired'      => \App\Models\JobApplication::where('status','hired')->count(),
                'rejected'   => \App\Models\JobApplication::where('status','rejected')->count(),
            ];
            $active = request('status','') === $val;
            $tabColors = [''=> 'slate','new'=>'blue','reviewed'=>'amber','shortlisted'=>'green','hired'=>'emerald','rejected'=>'red'];
            $col = $tabColors[$val];
        @endphp
        <a href="{{ route('admin.applications.index', array_filter(['status'=>$val])) }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition
                  {{ $active ? "bg-{$col}-600 text-white shadow-sm" : "bg-white text-slate-600 hover:bg-slate-50 border border-slate-200" }}">
            {{ $lbl }}
            <span class="{{ $active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }} px-1.5 py-0.5 rounded-full text-[10px] font-bold">{{ $counts[$val] }}</span>
        </a>
        @endforeach
    </div>
    <a href="{{ route('admin.vacancies.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-briefcase text-blue-500"></i> Manage Vacancies
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead><tr>
                <th></th>
                <th>Applicant</th>
                <th>Position Applied</th>
                <th class="hidden md:table-cell">Education</th>
                <th class="hidden lg:table-cell">Experience</th>
                <th>Applied</th>
                <th>Status</th>
                <th>Actions</th>
            </tr></thead>
            <tbody>
                @forelse($applications as $app)
                @php [$badgeCls, $badgeLbl] = $app->status_badge; @endphp
                <tr class="{{ !$app->is_read ? 'bg-blue-50/30' : '' }}">
                    <td class="w-6">
                        @if(!$app->is_read)
                        <div class="w-2 h-2 bg-blue-500 rounded-full mx-auto"></div>
                        @endif
                    </td>
                    <td>
                        <div class="font-semibold text-slate-800 text-sm">{{ $app->full_name }}</div>
                        <div class="text-xs text-slate-400">{{ $app->email }}</div>
                        <div class="text-xs text-slate-400">{{ $app->phone }}</div>
                    </td>
                    <td>
                        <div class="font-medium text-slate-700 text-sm">{{ $app->position }}</div>
                        <div class="text-xs text-slate-400">{{ $app->department }}</div>
                    </td>
                    <td class="hidden md:table-cell text-slate-600 text-sm">{{ $app->education }}</td>
                    <td class="hidden lg:table-cell text-slate-600 text-sm">{{ $app->experience }}</td>
                    <td class="text-xs text-slate-400">{{ $app->created_at->format('M d, Y') }}</td>
                    <td>
                        <span class="status-badge {{ $badgeCls }}">{{ $badgeLbl }}</span>
                    </td>
                    <td>
                        <div class="flex gap-1.5">
                            <a href="{{ route('admin.applications.show', $app) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.applications.destroy', $app) }}" method="POST"
                                  onsubmit="return confirm('Delete this application?')">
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
                        <i class="fas fa-file-alt text-4xl mb-3 opacity-20"></i>
                        <p class="text-sm font-medium">No applications yet</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($applications->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">{{ $applications->links() }}</div>
    @endif
</div>
@endsection
