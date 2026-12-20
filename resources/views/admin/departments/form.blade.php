@extends('layouts.admin')
@section('title', $department ? 'Edit ' . $department->title : 'Add Department')
@section('page-title', $department ? 'Edit Department' : 'Add New Department')
@section('page-subtitle', $department ? 'Update department details and content' : 'Create a new medical department')

@section('content')

<div class="mt-5 mb-6 flex items-center justify-between">
    <a href="{{ route('admin.departments.index') }}"
       class="inline-flex items-center gap-2 text-slate-500 hover:text-primary-600 text-sm font-medium transition-colors">
        <i class="fas fa-arrow-left text-xs"></i> Back to Departments
    </a>
    @if($department)
    <form action="{{ route('admin.departments.destroy', $department) }}" method="POST"
          onsubmit="return confirm('Delete «{{ $department->title }}» permanently? This cannot be undone.')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash-alt"></i> Delete Department
        </button>
    </form>
    @endif
</div>

<form action="{{ $department ? route('admin.departments.update',$department) : route('admin.departments.store') }}"
      method="POST" novalidate enctype="multipart/form-data">
    @csrf
    @if($department) @method('PUT') @endif

    <div class="grid xl:grid-cols-3 gap-6">

        {{-- ══ LEFT COLUMN — Main Content ══ --}}
        <div class="xl:col-span-2 space-y-5">

            {{-- Card: Identity --}}
            <div class="admin-card p-7">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-id-card text-blue-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">Department Identity</h3>
                        <p class="text-xs text-slate-400">Icon, name and description in all 3 languages</p>
                    </div>
                </div>

                {{-- Icon picker --}}
                <div class="mb-6 p-5 bg-gradient-to-br from-slate-50 to-blue-50 rounded-2xl border border-slate-200">
                    <label class="block text-sm font-bold text-slate-700 mb-3">Department Icon</label>
                    <div class="flex items-center gap-4 mb-4">
                        {{-- Live preview --}}
                        <div class="w-16 h-16 bg-white rounded-2xl shadow-md border border-slate-200 flex items-center justify-center flex-shrink-0" id="iconBox">
                            <i class="{{ old('icon', $department?->icon ?? 'fas fa-stethoscope') }} text-blue-600 text-2xl" id="iconPreview"></i>
                        </div>
                        <div class="flex-1">
                            <input type="text" name="icon" id="iconInput"
                                   value="{{ old('icon', $department?->icon ?? 'fas fa-stethoscope') }}"
                                   placeholder="fas fa-stethoscope"
                                   oninput="updateIconPreview(this.value)"
                                   class="w-full border border-slate-200 bg-white rounded-xl px-4 py-3 text-sm font-mono focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <p class="text-xs text-slate-400 mt-1.5">Type any Font Awesome 6 class name</p>
                        </div>
                    </div>
                    {{-- Quick pick grid --}}
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Quick Pick</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach([
                                ['fas fa-stethoscope','General Medicine'],
                                ['fas fa-child','Pediatrics'],
                                ['fas fa-female','Gynecology'],
                                ['fas fa-procedures','Surgery'],
                                ['fas fa-tooth','Dental'],
                                ['fas fa-eye','Ophthalmology'],
                                ['fas fa-brain','Neurology'],
                                ['fas fa-heartbeat','Cardiology'],
                                ['fas fa-syringe','Vaccination'],
                                ['fas fa-ambulance','Emergency'],
                                ['fas fa-flask','Laboratory'],
                                ['fas fa-x-ray','Radiology'],
                                ['fas fa-pills','Pharmacy'],
                                ['fas fa-bone','Orthopedics'],
                                ['fas fa-lungs','Pulmonology'],
                            ] as [$fi,$flabel])
                            <button type="button" onclick="pickIcon('{{ $fi }}')"
                                    title="{{ $flabel }}"
                                    class="w-10 h-10 bg-white hover:bg-blue-600 hover:text-white text-slate-600 rounded-xl border border-slate-200 hover:border-blue-600 flex items-center justify-center transition-all shadow-sm"
                                    id="pick-{{ str_replace([' ','fa-'], ['',''], $fi) }}">
                                <i class="{{ $fi }} text-sm"></i>
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Name --}}
                <div class="mb-5">
                    <x-lang-input label="Department Name" name="title"
                        :value="old('title', $department?->title ?? '')"
                        :value_am="old('title_am', $department?->title_am ?? '')"
                        :value_ti="old('title_ti', $department?->title_ti ?? '')"
                        :required="true"
                        placeholder_en="e.g. General Medicine"
                        placeholder_am="e.g. ጠቅላላ ሕክምና"
                        placeholder_ti="e.g. ሓፈሻዊ ሕክምና" />
                </div>

                {{-- Description --}}
                <x-lang-input label="Description" name="description" type="textarea" :rows="4"
                    :value="old('description', $department?->description ?? '')"
                    :value_am="old('description_am', $department?->description_am ?? '')"
                    :value_ti="old('description_ti', $department?->description_ti ?? '')"
                    :required="true"
                    placeholder_en="Describe what this department does and the conditions it treats..."
                    placeholder_am="ይህ ክፍል ምን እንደሚሠራ ያብራሩ..."
                    placeholder_ti="እዚ ክፍሊ ምንታይ ከምዝሳልጥ ግለጽ..." />
            </div>

            {{-- Card: Details --}}
            <div class="admin-card p-7">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-9 h-9 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle text-purple-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">Department Details</h3>
                        <p class="text-xs text-slate-400">Head doctor, services and photo</p>
                    </div>
                </div>

                {{-- Head Doctor --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Head of Department
                        <span class="text-slate-400 font-normal">(optional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fas fa-user-md text-sm"></i>
                        </div>
                        <input type="text" name="head_doctor"
                               value="{{ old('head_doctor', $department?->head_doctor) }}"
                               placeholder="e.g. Dr. Semere Tesfay"
                               class="w-full border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                {{-- Services Offered --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Services Offered
                        <span class="text-slate-400 font-normal">(comma-separated — shown as tags on the card)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute left-4 top-3.5 text-slate-400">
                            <i class="fas fa-list text-sm"></i>
                        </div>
                        <input type="text" name="services_offered"
                               value="{{ old('services_offered', $department?->services_offered) }}"
                               placeholder="e.g. Consultations, Vaccinations, Growth monitoring"
                               class="w-full border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                    <p class="text-xs text-slate-400 mt-1.5">
                        <i class="fas fa-info-circle mr-1"></i>
                        Each item separated by a comma appears as a blue tag on the public department card.
                    </p>
                </div>

                {{-- Photo --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Department Photo URL
                        <span class="text-slate-400 font-normal">(optional — overrides the icon banner)</span>
                    </label>
                    <div class="relative">
                        <input type="file" name="image_file" accept="image/*"
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                        <p class="text-xs text-slate-400 mb-2">Upload image — OR paste a URL below</p>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <i class="fas fa-image text-sm"></i>
                            </div>
                            <input type="text" name="image"
                                   value="{{ old('image', $department?->image) }}"
                                   placeholder="https://... or leave empty if uploading"
                                   class="w-full border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                   oninput="previewDeptImg(this.value)">
                        </div>
                    </div>
                    <div id="deptImgPreview" class="{{ $department?->image ? '' : 'hidden' }} mt-3">
                        <img id="deptImg" src="{{ $department?->image ?? '' }}"
                             class="h-36 w-full object-cover rounded-xl border border-slate-200" alt="Preview">
                    </div>
                </div>
            </div>

        </div>

        {{-- ══ RIGHT COLUMN — Settings & Save ══ --}}
        <div class="space-y-5">

            {{-- Save Card --}}
            <div class="admin-card p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-cloud-upload-alt text-emerald-600 text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Publish</h3>
                </div>

                {{-- Active toggle --}}
                <label class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-colors mb-5">
                    <div>
                        <div class="font-semibold text-slate-800 text-sm">Active (visible on website)</div>
                        <div class="text-xs text-slate-400 mt-0.5">Uncheck to hide from public</div>
                    </div>
                    <div class="relative flex-shrink-0 ml-4">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="dept_active" value="1"
                               @checked(old('is_active', $department?->is_active ?? true))
                               class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer">
                    </div>
                </label>

                {{-- Display Order --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $department?->sort_order ?? 0) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    <p class="text-xs text-slate-400 mt-1">Lower number = shown first</p>
                </div>

                {{-- Save button --}}
                <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white py-3.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all">
                    <i class="fas fa-save"></i>
                    {{ $department ? 'Update Department' : 'Create Department' }}
                </button>

                <a href="{{ route('admin.departments.index') }}"
                   class="w-full mt-3 bg-slate-100 hover:bg-slate-200 text-slate-700 py-3 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>

            {{-- Preview Card --}}
            <div class="admin-card p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-eye text-amber-600 text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Card Preview</h3>
                </div>

                {{-- Live mini card preview --}}
                <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white shadow-sm">
                    <div class="h-16 bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center" id="previewCardBanner">
                        <i class="{{ old('icon', $department?->icon ?? 'fas fa-stethoscope') }} text-white text-3xl" id="previewCardIcon"></i>
                    </div>
                    <div class="p-4">
                        <h4 class="font-bold text-slate-900 text-sm mb-1" id="previewCardTitle">
                            {{ old('title', $department?->title ?? 'Department Name') }}
                        </h4>
                        <p class="text-slate-500 text-xs line-clamp-2" id="previewCardDesc">
                            {{ old('description', $department?->description ?? 'Department description will appear here.') }}
                        </p>
                        <div class="mt-3 flex flex-wrap gap-1" id="previewTagsContainer">
                            @foreach(array_slice(explode(',', $department?->services_offered ?? 'Consultations, Treatment'), 0, 3) as $tag)
                            <span class="bg-blue-50 text-blue-700 text-[10px] font-medium px-2 py-0.5 rounded-full">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('departments') }}" target="_blank"
                   class="mt-3 w-full bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 py-2.5 rounded-xl font-semibold text-xs flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-external-link-alt text-xs"></i> View Public Page
                </a>
            </div>

            {{-- Delete Card (edit only) --}}
            @if($department)
            <div class="admin-card p-6 border-red-100 bg-red-50/30">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Danger Zone</h3>
                </div>
                <p class="text-xs text-slate-500 mb-4">Permanently delete this department. This action cannot be undone.</p>
                <form action="{{ route('admin.departments.destroy', $department) }}" method="POST"
                      onsubmit="return confirm('Delete «{{ $department->title }}» permanently?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-colors">
                        <i class="fas fa-trash-alt"></i> Delete Department
                    </button>
                </form>
            </div>
            @endif

        </div>
    </div>

</form>
@endsection

@push('scripts')
<script>
// ── Icon picker ───────────────────────────────────────────
function updateIconPreview(val) {
    var el  = document.getElementById('iconPreview');
    var el2 = document.getElementById('previewCardIcon');
    if (el)  el.className  = (val || 'fas fa-stethoscope') + ' text-blue-600 text-2xl';
    if (el2) el2.className = (val || 'fas fa-stethoscope') + ' text-white text-3xl';
}
function pickIcon(cls) {
    var input = document.getElementById('iconInput');
    if (input) { input.value = cls; updateIconPreview(cls); }
}

// ── Image preview ─────────────────────────────────────────
function previewDeptImg(url) {
    var p = document.getElementById('deptImgPreview');
    var i = document.getElementById('deptImg');
    if (url && url.startsWith('http')) { i.src = url; p.classList.remove('hidden'); }
    else { p.classList.add('hidden'); }
}

// ── Live card preview ─────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    var titleInput = document.querySelector('input[name="title"]');
    if (titleInput) {
        titleInput.addEventListener('input', function() {
            var el = document.getElementById('previewCardTitle');
            if (el) el.textContent = this.value || 'Department Name';
        });
    }
});
</script>
@endpush
