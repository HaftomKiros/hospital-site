@extends('layouts.admin')
@section('title','Departments')
@section('page-title','Departments')
@section('page-subtitle','Manage the hospital medical departments shown on /departments')

@section('content')

<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-6">
    <div class="flex items-center gap-3">
        <div class="text-sm text-slate-500">
            <span class="font-bold text-slate-700">{{ $departments->count() }}</span> department(s) total
        </div>
        <a href="{{ route('departments') }}" target="_blank"
           class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 font-semibold">
            <i class="fas fa-external-link-alt text-[10px]"></i> View Public Page
        </a>
    </div>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary btn-md">
        <i class="fas fa-plus"></i> Add Department
    </a>
</div>

@if($departments->count())
{{-- Card Grid View --}}
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($departments as $dept)
    <div class="admin-card overflow-hidden hover:shadow-lg transition-shadow group">

        {{-- Card header with gradient + icon --}}
        <div class="relative h-24 bg-gradient-to-br from-blue-600 to-blue-800 overflow-hidden">
            {{-- Background pattern --}}
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-2 right-4 w-20 h-20 border-2 border-white rounded-full"></div>
                <div class="absolute -top-4 -right-4 w-32 h-32 border-2 border-white rounded-full"></div>
            </div>

            {{-- Sort order badge --}}
            <div class="absolute top-3 left-3 bg-white/20 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                #{{ $dept->sort_order }}
            </div>

            {{-- Status badge --}}
            <div class="absolute top-3 right-3">
                @if($dept->is_active)
                <span class="bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-white rounded-full"></span> Active
                </span>
                @else
                <span class="bg-slate-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full">Hidden</span>
                @endif
            </div>

            {{-- Icon --}}
            <div class="absolute inset-0 flex items-center justify-center">
                @if(str_starts_with($dept->icon, 'fa'))
                <i class="{{ $dept->icon }} text-white text-4xl opacity-90"></i>
                @else
                <span class="text-5xl">{{ $dept->icon }}</span>
                @endif
            </div>
        </div>

        {{-- Card body --}}
        <div class="p-5">
            <h3 class="font-bold text-slate-900 text-base mb-1">{{ $dept->title }}</h3>
            <p class="text-slate-500 text-xs leading-relaxed line-clamp-2 mb-3">{{ $dept->description }}</p>

            {{-- Head doctor --}}
            @if($dept->head_doctor)
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
                <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user-md text-blue-600 text-[10px]"></i>
                </div>
                <span>{{ $dept->head_doctor }}</span>
            </div>
            @endif

            {{-- Service tags --}}
            @if($dept->services_offered)
            <div class="flex flex-wrap gap-1 mb-4">
                @foreach(array_slice(explode(',', $dept->services_offered), 0, 3) as $tag)
                <span class="bg-blue-50 text-blue-700 text-[10px] font-semibold px-2 py-0.5 rounded-full">{{ trim($tag) }}</span>
                @endforeach
                @if(count(explode(',', $dept->services_offered)) > 3)
                <span class="bg-slate-100 text-slate-500 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                    +{{ count(explode(',', $dept->services_offered)) - 3 }} more
                </span>
                @endif
            </div>
            @endif

            {{-- Action buttons --}}
            <div class="flex gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.departments.edit', $dept) }}"
                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-1.5 transition-colors">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST"
                      onsubmit="return confirm('Delete «{{ addslashes($dept->title) }}»?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="w-10 h-9 bg-red-50 hover:bg-red-600 hover:text-white text-red-500 rounded-xl flex items-center justify-center transition-colors border border-red-100 hover:border-red-600">
                        <i class="fas fa-trash-alt text-xs"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
    @endforeach

    {{-- Add new card --}}
    <a href="{{ route('admin.departments.create') }}"
       class="border-2 border-dashed border-slate-300 hover:border-blue-400 rounded-2xl flex flex-col items-center justify-center gap-3 p-8 text-slate-400 hover:text-blue-600 transition-colors min-h-[200px] group">
        <div class="w-12 h-12 bg-slate-100 group-hover:bg-blue-100 rounded-2xl flex items-center justify-center transition-colors">
            <i class="fas fa-plus text-lg"></i>
        </div>
        <span class="text-sm font-semibold">Add New Department</span>
    </a>

</div>

@else
<div class="admin-card text-center py-20">
    <div class="w-20 h-20 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-stethoscope text-4xl text-slate-300"></i>
    </div>
    <h3 class="font-bold text-slate-700 text-lg mb-2">No Departments Yet</h3>
    <p class="text-slate-400 text-sm mb-6">Create your first medical department to show on the website.</p>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary btn-md inline-flex">
        <i class="fas fa-plus"></i> Add First Department
    </a>
</div>
@endif

@endsection
