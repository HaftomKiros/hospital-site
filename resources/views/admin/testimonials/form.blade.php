@extends('layouts.admin')
@section('title', $testimonial ? 'Edit Testimonial' : 'Add Testimonial')
@section('page-title', $testimonial ? 'Edit Testimonial' : 'Add New Testimonial')
@section('page-subtitle', 'Each text field supports English, Amharic and Tigrinya')

@section('content')
<div class="flex justify-between items-center mt-5 mb-4">
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Testimonials
    </a>
</div>

<div class="max-w-2xl">
    <div class="admin-card p-7">

        <div class="flex items-start gap-3 p-4 bg-blue-50 border border-blue-100 rounded-xl mb-6">
            <i class="fas fa-language text-blue-500 mt-0.5"></i>
            <p class="text-xs text-blue-700">
                Role and Content support <strong>English</strong>, <strong>አማርኛ</strong> and <strong>ትግርኛ</strong>.
                If the other languages are left empty, English is shown as fallback.
            </p>
        </div>

        <form action="{{ $testimonial ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
              method="POST" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @if($testimonial) @method('PUT') @endif

            {{-- Name (not translatable — proper noun) --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Patient Name *</label>
                <input type="text" name="name" required
                       value="{{ old('name', $testimonial?->name) }}"
                       placeholder="e.g. Miriam Haile"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            {{-- Role — 3 languages --}}
            <x-lang-input
                label="Role / Title"
                name="role"
                :value="old('role', $testimonial?->role ?? 'Patient')"
                :value_am="old('role_am', $testimonial?->role_am ?? '')"
                :value_ti="old('role_ti', $testimonial?->role_ti ?? '')"
                placeholder_en="e.g. Patient, Family Member"
                placeholder_am="e.g. ታካሚ"
                placeholder_ti="e.g. ሕሙም"
            />

            {{-- Star rating --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">Star Rating *</label>
                <div class="flex gap-3 flex-wrap">
                    @for($i=1;$i<=5;$i++)
                    <label class="flex items-center gap-2 cursor-pointer p-3 rounded-xl border-2 transition
                                  {{ old('rating', $testimonial?->rating ?? 5) == $i ? 'border-amber-400 bg-amber-50' : 'border-slate-200 hover:border-amber-300' }}"
                           id="ratingLabel{{ $i }}">
                        <input type="radio" name="rating" value="{{ $i }}"
                               @checked(old('rating', $testimonial?->rating ?? 5) == $i)
                               class="hidden" onclick="highlightRating({{ $i }})">
                        <span class="text-amber-400 font-bold text-sm">{{ $i }} {{ str_repeat('★',$i) }}</span>
                    </label>
                    @endfor
                </div>
            </div>

            {{-- Content — 3 languages --}}
            <x-lang-input
                label="Testimonial Content"
                name="content"
                type="textarea"
                :rows="5"
                :value="old('content', $testimonial?->content ?? '')"
                :value_am="old('content_am', $testimonial?->content_am ?? '')"
                :value_ti="old('content_ti', $testimonial?->content_ti ?? '')"
                :required="true"
                placeholder_en="Write the patient's experience in English..."
                placeholder_am="የታካሚውን ልምምድ በአማርኛ ይፃፉ..."
                placeholder_ti="ናይ ሕሙም ተሞክሮ ብትግርኛ ጸሓፍ..."
            />

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $testimonial?->sort_order ?? 0) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div class="flex items-center gap-3 mt-7">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="t_active" value="1"
                           @checked(old('is_active', $testimonial?->is_active ?? true))
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer">
                    <label for="t_active" class="text-sm font-medium text-slate-700 cursor-pointer">Show on website</label>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fas fa-save"></i>
                    {{ $testimonial ? 'Update Testimonial' : 'Add Testimonial' }}
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-ghost btn-md">
                    <i class="fas fa-times"></i> Cancel
                </a>
                @if($testimonial)
                <button type="button" class="btn btn-danger btn-md ml-auto"
                        onclick="document.getElementById('delete-testimonial-form').submit()">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
                @endif
            </div>
        </form>

        @if($testimonial)
        <form id="delete-testimonial-form"
              action="{{ route('admin.testimonials.destroy', $testimonial) }}"
              method="POST"
              onsubmit="return confirm('Delete this testimonial?')">
            @csrf @method('DELETE')
        </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function highlightRating(val) {
    for (let i = 1; i <= 5; i++) {
        const lbl = document.getElementById('ratingLabel' + i);
        if (i === val) {
            lbl.classList.add('border-amber-400','bg-amber-50');
            lbl.classList.remove('border-slate-200');
        } else {
            lbl.classList.remove('border-amber-400','bg-amber-50');
            lbl.classList.add('border-slate-200');
        }
    }
}
</script>
@endpush
