@extends('layouts.admin')
@section('title', $vacancy ? 'Edit Vacancy' : 'Add Vacancy')
@section('page-title', $vacancy ? 'Edit Job Vacancy' : 'Add New Job Vacancy')
@section('page-subtitle', 'Job posting visible on the public careers page')

@section('content')
<div class="flex justify-between items-center mt-5 mb-4">
    <a href="{{ route('admin.vacancies.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Vacancies
    </a>
</div>

<div class="max-w-3xl">
    <div class="admin-card p-7">
        <form action="{{ $vacancy ? route('admin.vacancies.update',$vacancy) : route('admin.vacancies.store') }}"
              method="POST" class="space-y-5">
            @csrf
            @if($vacancy) @method('PUT') @endif

            {{-- Title + Department --}}
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Job Title *</label>
                    <input type="text" name="title" required
                           value="{{ old('title', $vacancy?->title) }}"
                           placeholder="e.g. General Physician"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Department *</label>
                    <input type="text" name="department" required
                           value="{{ old('department', $vacancy?->department) }}"
                           placeholder="e.g. Medical Staff, Nursing"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>

            {{-- Type + Location + Slots --}}
            <div class="grid sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Employment Type *</label>
                    <select name="type" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                        @foreach(['Full-time','Part-time','Contract'] as $t)
                        <option value="{{ $t }}" @selected(old('type', $vacancy?->type ?? 'Full-time') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Location</label>
                    <input type="text" name="location"
                           value="{{ old('location', $vacancy?->location ?? 'Semere Primary Hospital') }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">No. of Positions</label>
                    <input type="number" name="vacancies_count" min="1"
                           value="{{ old('vacancies_count', $vacancy?->vacancies_count ?? 1) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>

            {{-- Salary + Deadline --}}
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Salary Range <span class="text-slate-400 font-normal">(optional)</span></label>
                    <input type="text" name="salary_range"
                           value="{{ old('salary_range', $vacancy?->salary_range) }}"
                           placeholder="e.g. Competitive / 15,000–20,000 ETB"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Application Deadline <span class="text-slate-400 font-normal">(optional)</span></label>
                    <input type="date" name="deadline"
                           value="{{ old('deadline', $vacancy?->deadline?->format('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>

            {{-- Requirements --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Requirements / Summary *</label>
                <textarea name="requirements" rows="3" required
                          placeholder="Short summary of experience and qualifications needed..."
                          class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ old('requirements', $vacancy?->requirements) }}</textarea>
                <p class="text-xs text-slate-400 mt-1">This is shown on the vacancy card on the public page.</p>
            </div>

            {{-- Responsibilities --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Key Responsibilities <span class="text-slate-400 font-normal">(optional — shown on detail view)</span></label>
                <textarea name="responsibilities" rows="4"
                          placeholder="• Conduct outpatient consultations&#10;• Diagnose and treat illnesses&#10;• Maintain patient records"
                          class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ old('responsibilities', $vacancy?->responsibilities) }}</textarea>
            </div>

            {{-- Qualifications --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Required Qualifications <span class="text-slate-400 font-normal">(optional)</span></label>
                <textarea name="qualifications" rows="3"
                          placeholder="• Medical Degree (MD or MBBS)&#10;• Valid medical license&#10;• 5+ years clinical experience"
                          class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ old('qualifications', $vacancy?->qualifications) }}</textarea>
            </div>

            {{-- Sort + Active --}}
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $vacancy?->sort_order ?? 0) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div class="flex items-center gap-3 mt-7">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="v_active" value="1"
                           @checked(old('is_active', $vacancy?->is_active ?? true))
                           class="w-5 h-5 rounded border-slate-300 text-blue-600 cursor-pointer">
                    <label for="v_active" class="text-sm font-medium text-slate-700 cursor-pointer">
                        Published <span class="text-slate-400 font-normal">(visible on website)</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fas fa-save"></i>
                    {{ $vacancy ? 'Update Vacancy' : 'Publish Vacancy' }}
                </button>
                <a href="{{ route('admin.vacancies.index') }}" class="btn btn-ghost btn-md">
                    <i class="fas fa-times"></i> Cancel
                </a>
                @if($vacancy)
                <button type="button" class="btn btn-danger btn-md ml-auto"
                        onclick="document.getElementById('delete-vacancy-form').submit()">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
                @endif
            </div>
        </form>

        @if($vacancy)
        <form id="delete-vacancy-form"
              action="{{ route('admin.vacancies.destroy', $vacancy) }}"
              method="POST"
              onsubmit="return confirm('Delete this vacancy permanently?')">
            @csrf @method('DELETE')
        </form>
        @endif
    </div>
</div>
@endsection
