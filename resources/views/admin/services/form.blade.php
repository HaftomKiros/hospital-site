@extends('layouts.admin')
@section('title', $service ? 'Edit Service' : 'Add Service')
@section('page-title', $service ? 'Edit Service' : 'Add New Service')
@section('page-subtitle', $service ? 'Update service details' : 'Create a new hospital service')

@section('content')
<div class="flex justify-between items-center mt-5 mb-4">
    <a href="{{ route('admin.services.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Services
    </a>
</div>

<div>
    <div class="admin-card p-7">

        {{-- Language note --}}
        <div class="flex items-start gap-3 p-4 bg-blue-50 border border-blue-100 rounded-xl mb-6">
            <i class="fas fa-language text-blue-500 mt-0.5"></i>
            <p class="text-xs text-blue-700">
                Each text field has <strong>English</strong>, <strong>አማርኛ (Amharic)</strong> and <strong>ትግርኛ (Tigrinya)</strong> tabs.
                English is required. If the others are left empty, English is used as fallback.
            </p>
        </div>

        <form action="{{ $service ? route('admin.services.update', $service) : route('admin.services.store') }}"
              method="POST" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @if($service) @method('PUT') @endif

            {{-- Department --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Department <span class="text-slate-400 font-normal">(optional — groups service under a department tab)</span>
                </label>
                <select name="department_id"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 bg-white">
                    <option value="">— No department / General —</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}"
                        @selected(old('department_id', $service?->department_id) == $dept->id)>
                        {{ $dept->title }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Icon --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Service Icon <span class="text-slate-400 font-normal">(emoji or Font Awesome class e.g. fas fa-heartbeat)</span>
                </label>
                <div class="flex items-center gap-4">
                    <input type="text" name="icon" id="iconInput"
                           value="{{ old('icon', $service?->icon ?? '🏥') }}"
                           class="w-40 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    <div class="text-xs text-slate-400">🏥 🩺 💊 🔬 🧬 🩻 🩹 🫀 🧠 👨‍⚕️ 🚑</div>
                </div>
            </div>

            {{-- Title — 3 languages --}}
            <x-lang-input
                label="Service Title"
                name="title"
                :value="old('title', $service?->title ?? '')"
                :value_am="old('title_am', $service?->title_am ?? '')"
                :value_ti="old('title_ti', $service?->title_ti ?? '')"
                :required="true"
                placeholder_en="e.g. General Medicine"
                placeholder_am="e.g. ጠቅላላ ሕክምና"
                placeholder_ti="e.g. ሓፈሻዊ ሕክምና"
            />

            {{-- Description — 3 languages --}}
            <x-lang-input
                label="Description"
                name="description"
                type="textarea"
                :rows="4"
                :value="old('description', $service?->description ?? '')"
                :value_am="old('description_am', $service?->description_am ?? '')"
                :value_ti="old('description_ti', $service?->description_ti ?? '')"
                :required="true"
                placeholder_en="Describe this service in English..."
                placeholder_am="የዚህን አገልግሎት ዝርዝር በአማርኛ ይፃፉ..."
                placeholder_ti="ናይዚ አገልግሎት ዝርዝር ብትግርኛ ጸሓፍ..."
            />

            {{-- Sort + Active --}}
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $service?->sort_order ?? 0) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    <p class="text-xs text-slate-400 mt-1">Lower = shown first</p>
                </div>
                <div class="flex items-center gap-3 mt-7">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           @checked(old('is_active', $service?->is_active ?? true))
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer">
                    <label for="is_active" class="text-sm font-medium text-slate-700 cursor-pointer">
                        Active <span class="text-slate-400 font-normal">(visible on website)</span>
                    </label>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fas fa-save"></i>
                    {{ $service ? 'Update Service' : 'Create Service' }}
                </button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-ghost btn-md">
                    <i class="fas fa-times"></i> Cancel
                </a>
                @if($service)
                <button type="button" onclick="document.getElementById('delete-service-form').submit()"
                        class="btn btn-danger btn-md ml-auto"
                        onclick="return confirm('Delete this service permanently?')">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
                @endif
            </div>
        </form>

        {{-- Delete form sits OUTSIDE the update form to avoid nested form bug --}}
        @if($service)
        <form id="delete-service-form"
              action="{{ route('admin.services.destroy', $service) }}"
              method="POST"
              onsubmit="return confirm('Delete this service permanently?')">
            @csrf @method('DELETE')
        </form>
        @endif
    </div>
</div>
@endsection
