@extends('layouts.admin')
@section('title', 'Services')
@section('page-title', 'Services')
@section('page-subtitle', 'Manage the hospital services shown on the website')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-4">
    <div class="text-sm text-slate-500">{{ $services->count() }} service(s) total</div>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-md">
        <i class="fas fa-plus"></i> Add New Service
    </a>
</div>

<div class="admin-card overflow-hidden">
    <table class="w-full admin-table">
        <thead><tr>
            <th>Icon</th>
            <th>Service Title</th>
            <th class="hidden md:table-cell">Department</th>
            <th class="hidden lg:table-cell">Description</th>
            <th>Sort</th>
            <th>Status</th>
            <th>Actions</th>
        </tr></thead>
        <tbody>
            @forelse($services as $service)
            <tr>
                <td class="text-2xl w-12">
                    @if(str_starts_with($service->icon ?? '', 'fa'))
                        <i class="{{ $service->icon }} text-blue-500"></i>
                    @else
                        {{ $service->icon }}
                    @endif
                </td>
                <td>
                    <div class="font-semibold text-slate-800">{{ $service->title }}</div>
                </td>
                <td class="hidden md:table-cell">
                    @if($service->department)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-medium">
                            <i class="fas fa-hospital text-[10px]"></i>
                            {{ $service->department->title }}
                        </span>
                    @else
                        <span class="text-slate-400 text-xs">— General —</span>
                    @endif
                </td>
                <td class="hidden lg:table-cell max-w-xs">
                    <p class="truncate text-slate-500 text-xs">{{ $service->description }}</p>
                </td>
                <td class="text-slate-500 text-sm">{{ $service->sort_order }}</td>
                <td>
                    @if($service->is_active)
                    <span class="status-badge bg-emerald-100 text-emerald-700"><i class="fas fa-circle text-[6px]"></i> Active</span>
                    @else
                    <span class="status-badge bg-slate-100 text-slate-500"><i class="fas fa-circle text-[6px]"></i> Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-ghost btn-sm">
                            <i class="fas fa-edit text-blue-500"></i> Edit
                        </a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                              onsubmit="return confirm('Delete «{{ $service->title }}»?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7">
                <div class="text-center py-16 text-slate-400">
                    <i class="fas fa-stethoscope text-4xl mb-3 opacity-20"></i>
                    <p class="text-sm font-medium">No services yet</p>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm mt-4 inline-flex">
                        <i class="fas fa-plus"></i> Add First Service
                    </a>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
