@extends('layouts.admin')
@section('title', 'Testimonials')
@section('page-title', 'Testimonials')
@section('page-subtitle', 'Manage patient reviews shown on the website')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-4">
    <div class="text-sm text-slate-500">{{ $testimonials->count() }} testimonial(s)</div>
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-md">
        <i class="fas fa-plus"></i> Add Testimonial
    </a>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($testimonials as $t)
    <div class="admin-card p-6 flex flex-col">
        {{-- Stars --}}
        <div class="flex gap-0.5 mb-3">
            @for($i=0;$i<$t->rating;$i++)<i class="fas fa-star text-amber-400 text-sm"></i>@endfor
            @for($i=$t->rating;$i<5;$i++)<i class="fas fa-star text-slate-200 text-sm"></i>@endfor
            <span class="ml-auto">
                @if($t->is_active)
                <span class="status-badge bg-emerald-100 text-emerald-700">Active</span>
                @else
                <span class="status-badge bg-slate-100 text-slate-500">Hidden</span>
                @endif
            </span>
        </div>

        {{-- Quote --}}
        <p class="text-slate-600 text-sm italic leading-relaxed flex-1 mb-5">
            "{{ Str::limit($t->content, 130) }}"
        </p>

        {{-- Author --}}
        <div class="flex items-center gap-3 mb-4 pt-4 border-t border-slate-100">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-white font-bold text-sm">{{ strtoupper(substr($t->name,0,1)) }}</span>
            </div>
            <div>
                <div class="font-semibold text-slate-900 text-sm">{{ $t->name }}</div>
                <div class="text-xs text-slate-400">{{ $t->role ?? 'Patient' }}</div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-2">
            <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-ghost btn-sm flex-1 justify-center">
                <i class="fas fa-edit text-blue-500"></i> Edit
            </a>
            <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST"
                  onsubmit="return confirm('Delete this testimonial?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-3 admin-card text-center py-20 text-slate-400">
        <i class="fas fa-quote-left text-5xl mb-3 opacity-20"></i>
        <p class="text-sm font-medium">No testimonials yet</p>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm mt-4 inline-flex">
            <i class="fas fa-plus"></i> Add First Testimonial
        </a>
    </div>
    @endforelse
</div>
@endsection
