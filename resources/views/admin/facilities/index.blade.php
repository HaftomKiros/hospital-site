@extends('layouts.admin')
@section('title', 'Departments')
@section('page-title', 'Departments & Facilities')
@section('page-subtitle', 'Manage the hospital departments shown on the website')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-4">
    <div class="text-sm text-slate-500">{{ $facilities->count() }} department(s) total</div>
    <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary btn-md">
        <i class="fas fa-plus"></i> Add Department
    </a>
</div>

<div class="admin-card overflow-hidden">
    <table class="w-full admin-table">
        <thead><tr>
            <th>Icon</th>
            <th>Department Name</th>
            <th class="hidden lg:table-cell">Description</th>
            <th>Status</th>
            <th>Actions</th>
        </tr></thead>
        <tbody>
            @forelse($facilities as $facility)
            <tr>
                <td class="text-3xl w-16">{{ $facility->icon }}</td>
                <td>
                    <div class="font-semibold text-slate-800">{{ $facility->title }}</div>
                </td>
                <td class="hidden lg:table-cell max-w-sm">
                    <p class="truncate text-slate-500 text-xs">{{ $facility->description }}</p>
                </td>
                <td>
                    @if($facility->is_active)
                    <span class="status-badge bg-emerald-100 text-emerald-700"><i class="fas fa-circle text-[6px]"></i> Active</span>
                    @else
                    <span class="status-badge bg-slate-100 text-slate-500"><i class="fas fa-circle text-[6px]"></i> Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn btn-ghost btn-sm">
                            <i class="fas fa-edit text-blue-500"></i> Edit
                        </a>
                        <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST"
                              onsubmit="return confirm('Delete «{{ $facility->title }}»?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">
                <div class="text-center py-16 text-slate-400">
                    <i class="fas fa-building text-4xl mb-3 opacity-20"></i>
                    <p class="text-sm font-medium">No departments yet</p>
                    <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary btn-sm mt-4 inline-flex">
                        <i class="fas fa-plus"></i> Add First Department
                    </a>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
