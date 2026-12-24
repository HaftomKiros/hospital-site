@extends('layouts.admin')
@section('title', $facility ? 'Edit Department' : 'Add Department')
@section('page-title', $facility ? 'Edit Department' : 'Add New Department')
@section('page-subtitle', 'Each field supports English, Amharic and Tigrinya')

@section('content')
<div class="flex justify-between items-center mt-5 mb-4">
    <a href="{{ route('admin.facilities.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Departments
    </a>
</div>

<div>
    <div class="admin-card p-7">

        <div class="flex items-start gap-3 p-4 bg-blue-50 border border-blue-100 rounded-xl mb-6">
            <i class="fas fa-language text-blue-500 mt-0.5"></i>
            <p class="text-xs text-blue-700">
                Each text field has <strong>English</strong>, <strong>አማርኛ (Amharic)</strong> and <strong>ትግርኛ (Tigrinya)</strong> tabs.
                English is required. If the other languages are left empty, English is shown as fallback.
            </p>
        </div>

        <form action="{{ $facility ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
              method="POST" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @if($facility) @method('PUT') @endif

            {{-- Icon --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Icon <span class="text-slate-400 font-normal">(emoji)</span></label>
                <div class="flex items-center gap-4">
                    <input type="text" name="icon" value="{{ old('icon', $facility?->icon ?? '🏥') }}"
                           class="w-24 text-center text-3xl border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:border-blue-500">
                    <div class="text-xs text-slate-400">🏥 🔬 🩺 🚑 💊 🩻 🫀 🧬 🏨 🩹</div>
                </div>
            </div>

            {{-- Title --}}
            <x-lang-input
                label="Department Name"
                name="title"
                :value="old('title', $facility?->title ?? '')"
                :value_am="old('title_am', $facility?->title_am ?? '')"
                :value_ti="old('title_ti', $facility?->title_ti ?? '')"
                :required="true"
                placeholder_en="e.g. 24/7 Emergency Unit"
                placeholder_am="e.g. 24/7 አስቸኳይ ክፍል"
                placeholder_ti="e.g. 24/7 ህጹጽ ክፍሊ"
            />

            {{-- Description --}}
            <x-lang-input
                label="Description"
                name="description"
                type="textarea"
                :rows="4"
                :value="old('description', $facility?->description ?? '')"
                :value_am="old('description_am', $facility?->description_am ?? '')"
                :value_ti="old('description_ti', $facility?->description_ti ?? '')"
                :required="true"
                placeholder_en="Describe this department..."
                placeholder_am="ስለዚህ ክፍል በአማርኛ ይፃፉ..."
                placeholder_ti="ብዛዕባ ናይዚ ክፍሊ ብትግርኛ ጸሓፍ..."
            />

            {{-- Image URL --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Facility Image <span class="text-slate-400 font-normal">(optional)</span></label>
                <input type="file" name="image_file" accept="image/*"
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                <p class="text-xs text-slate-400 mb-2">Upload image — OR paste a URL below</p>
                <input type="text" name="image_url"
                       value="{{ old('image_url', $facility?->image) }}"
                       placeholder="https://... or leave empty if uploading"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                       oninput="previewFacImg(this.value)">
                <div id="facImgPreview" class="{{ $facility?->image ? '' : 'hidden' }} mt-2">
                    <img id="facImg" src="{{ $facility?->image ?? '' }}" class="h-24 rounded-xl object-cover border border-slate-200" alt="Preview">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $facility?->sort_order ?? 0) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div class="flex items-center gap-3 mt-7">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="fac_active" value="1"
                           @checked(old('is_active', $facility?->is_active ?? true))
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer">
                    <label for="fac_active" class="text-sm font-medium text-slate-700 cursor-pointer">Active</label>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fas fa-save"></i>
                    {{ $facility ? 'Update Department' : 'Create Department' }}
                </button>
                <a href="{{ route('admin.facilities.index') }}" class="btn btn-ghost btn-md">
                    <i class="fas fa-times"></i> Cancel
                </a>
                @if($facility)
                <button type="button" class="btn btn-danger btn-md ml-auto"
                        onclick="document.getElementById('delete-facility-form').submit()">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
                @endif
            </div>
        </form>

        @if($facility)
        <form id="delete-facility-form"
              action="{{ route('admin.facilities.destroy', $facility) }}"
              method="POST"
              onsubmit="return confirm('Delete this facility permanently?')">
            @csrf @method('DELETE')
        </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewFacImg(url) {
    const p = document.getElementById('facImgPreview');
    const i = document.getElementById('facImg');
    if (url && url.startsWith('http')) { i.src = url; p.classList.remove('hidden'); }
    else { p.classList.add('hidden'); }
}
</script>
@endpush
