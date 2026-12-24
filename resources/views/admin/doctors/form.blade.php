@extends('layouts.admin')
@section('title', $doctor ? 'Edit Doctor' : 'Add Doctor')
@section('page-title', $doctor ? 'Edit Doctor' : 'Add New Doctor')
@section('page-subtitle', 'Each text field supports English, Amharic and Tigrinya')

@section('content')
<div class="flex justify-between items-center mt-5 mb-4">
    <a href="{{ route('admin.doctors.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Doctors
    </a>
</div>

<div>
    <div class="admin-card p-7">

        <div class="flex items-start gap-3 p-4 bg-blue-50 border border-blue-100 rounded-xl mb-6">
            <i class="fas fa-language text-blue-500 mt-0.5"></i>
            <p class="text-xs text-blue-700">
                Specialty and Bio support <strong>English</strong>, <strong>አማርኛ</strong> and <strong>ትግርኛ</strong>.
                English is always required. The other languages show when a visitor changes the language.
            </p>
        </div>

        <form action="{{ $doctor ? route('admin.doctors.update', $doctor) : route('admin.doctors.store') }}"
              method="POST" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @if($doctor) @method('PUT') @endif

            {{-- Department --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Department</label>
                <select name="department_id"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 bg-white">
                    <option value="">— No department —</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}"
                        @selected(old('department_id', $doctor?->department_id) == $dept->id)>
                        {{ $dept->title }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Name + Experience (not translatable — proper nouns / numbers) --}}
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name *</label>
                    <input type="text" name="name" required
                           value="{{ old('name', $doctor?->name) }}"
                           placeholder="e.g. Dr. Semere Tesfay"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Years of Experience</label>
                    <input type="text" name="experience"
                           value="{{ old('experience', $doctor?->experience) }}"
                           placeholder="e.g. 10 Years"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $doctor?->email) }}"
                           placeholder="doctor@semerehospital.com"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Phone</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $doctor?->phone) }}"
                           placeholder="+251 ..."
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>

            {{-- Specialty — 3 languages --}}
            <x-lang-input
                label="Specialty"
                name="specialty"
                :value="old('specialty', $doctor?->specialty ?? '')"
                :value_am="old('specialty_am', $doctor?->specialty_am ?? '')"
                :value_ti="old('specialty_ti', $doctor?->specialty_ti ?? '')"
                :required="true"
                placeholder_en="e.g. General Physician"
                placeholder_am="e.g. ጠቅላላ ሐኪም"
                placeholder_ti="e.g. ሓፈሻዊ ሓኪም"
            />

            {{-- Bio — 3 languages --}}
            <x-lang-input
                label="Bio / About"
                name="bio"
                type="textarea"
                :rows="3"
                :value="old('bio', $doctor?->bio ?? '')"
                :value_am="old('bio_am', $doctor?->bio_am ?? '')"
                :value_ti="old('bio_ti', $doctor?->bio_ti ?? '')"
                placeholder_en="Brief professional biography..."
                placeholder_am="አጭር የሙያ ታሪክ..."
                placeholder_ti="ሓጺር ሞያዊ ታሪኽ..."
            />

            {{-- Photo URL --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Doctor Photo</label>
                {{-- File upload --}}
                <input type="file" name="image_file" accept="image/*"
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                <p class="text-xs text-slate-400 mb-2">Upload photo — OR paste a URL below</p>
                <input type="text" name="image_url"
                       value="{{ old('image_url', $doctor?->image) }}"
                       placeholder="https://... or leave empty if uploading"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                       oninput="previewPhoto(this.value)">
                <div id="photoPreview" class="{{ $doctor?->image ? '' : 'hidden' }} mt-3">
                    <img id="photoImg" src="{{ $doctor?->image ?? '' }}"
                         class="h-28 w-28 rounded-xl object-cover border border-slate-200" alt="Preview">
                </div>
            </div>

            {{-- Sort order --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Display Order</label>
                <input type="number" name="sort_order" min="0"
                       value="{{ old('sort_order', $doctor?->sort_order ?? 0) }}"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
            </div>

            {{-- Toggles --}}
            <div class="flex flex-wrap gap-6 p-4 bg-slate-50 rounded-xl">
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="hidden" name="is_available" value="0">
                    <input type="checkbox" name="is_available" value="1"
                           @checked(old('is_available', $doctor?->is_available ?? true))
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer">
                    <span class="text-sm font-medium text-slate-700">Available for appointments</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $doctor?->is_active ?? true))
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer">
                    <span class="text-sm font-medium text-slate-700">Show on website</span>
                </label>
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fas fa-save"></i>
                    {{ $doctor ? 'Update Doctor' : 'Add Doctor' }}
                </button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-ghost btn-md">
                    <i class="fas fa-times"></i> Cancel
                </a>
                @if($doctor)
                <button type="button" class="btn btn-danger btn-md ml-auto"
                        onclick="document.getElementById('delete-doctor-form').submit()">
                    <i class="fas fa-trash-alt"></i> Delete Doctor
                </button>
                @endif
            </div>
        </form>

        @if($doctor)
        <form id="delete-doctor-form"
              action="{{ route('admin.doctors.destroy', $doctor) }}"
              method="POST"
              onsubmit="return confirm('Remove Dr. {{ addslashes($doctor->name) }} permanently?')">
            @csrf @method('DELETE')
        </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewPhoto(url) {
    const p = document.getElementById('photoPreview');
    const i = document.getElementById('photoImg');
    if (url && url.startsWith('http')) { i.src = url; p.classList.remove('hidden'); }
    else { p.classList.add('hidden'); }
}
</script>
@endpush
