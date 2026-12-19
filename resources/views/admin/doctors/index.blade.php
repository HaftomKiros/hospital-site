@extends('layouts.admin')
@section('title', 'Doctors')
@section('page-title', 'Doctors')
@section('page-subtitle', 'Manage the hospital medical team')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-4">
    <div class="text-sm text-slate-500">{{ $doctors->count() }} doctor(s) on record</div>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary btn-md">
        <i class="fas fa-user-plus"></i> Add New Doctor
    </a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @forelse($doctors as $doctor)
    <div class="admin-card overflow-hidden flex flex-col">
        {{-- Photo --}}
        <div class="relative h-52 bg-slate-100 overflow-hidden">
            <img src="{{ $doctor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&background=1a56db&color=fff&size=400' }}"
                 alt="{{ $doctor->name }}" class="w-full h-full object-cover">
            {{-- Inactive overlay --}}
            @if(!$doctor->is_active)
            <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center">
                <span class="text-white text-xs font-bold bg-slate-700 px-3 py-1 rounded-full">Inactive</span>
            </div>
            @endif
            {{-- Available badge --}}
            <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full
                {{ $doctor->is_available ? 'bg-emerald-500 text-white' : 'bg-slate-500 text-white' }}">
                <i class="fas fa-circle text-[6px] mr-1"></i>
                {{ $doctor->is_available ? 'Available' : 'Busy' }}
            </span>
        </div>

        {{-- Info --}}
        <div class="p-5 flex-1 flex flex-col">
            <h3 class="font-bold text-slate-900 text-sm">{{ $doctor->name }}</h3>
            <p class="text-blue-600 text-xs font-medium mt-0.5">{{ $doctor->specialty }}</p>
            <p class="text-slate-400 text-xs mt-1 flex items-center gap-1.5">
                <i class="fas fa-briefcase text-[10px]"></i> {{ $doctor->experience ?? 'N/A' }}
            </p>
            @if($doctor->email)
            <p class="text-slate-400 text-xs mt-1 flex items-center gap-1.5 truncate">
                <i class="fas fa-envelope text-[10px]"></i> {{ $doctor->email }}
            </p>
            @endif

            {{-- Action buttons --}}
            <div class="flex gap-2 mt-4 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.doctors.edit', $doctor) }}"
                   class="btn btn-ghost btn-sm flex-1 justify-center">
                    <i class="fas fa-edit text-blue-500"></i> Edit
                </a>
                <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST"
                      onsubmit="return confirm('Remove Dr. {{ addslashes($doctor->name) }} from the team?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-4 admin-card text-center py-20 text-slate-400">
        <i class="fas fa-user-md text-5xl mb-3 opacity-20"></i>
        <p class="text-sm font-medium">No doctors added yet</p>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary btn-sm mt-4 inline-flex">
            <i class="fas fa-user-plus"></i> Add First Doctor
        </a>
    </div>
    @endforelse
</div>
@endsection
