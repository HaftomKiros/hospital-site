<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\CacheHelper;
use App\Models\JobVacancy;
use Illuminate\Http\Request;

class JobVacancyController extends Controller
{
    public function index()
    {
        return view('admin.careers.vacancies.index', [
            'vacancies' => JobVacancy::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.careers.vacancies.form', ['vacancy' => null]);
    }

    public function store(Request $request)
    {
        JobVacancy::create($this->validated($request));
        CacheHelper::clearContent();
        return redirect()->route('admin.vacancies.index')
                         ->with('success', 'Job vacancy created successfully!');
    }

    public function edit(JobVacancy $vacancy)
    {
        return view('admin.careers.vacancies.form', compact('vacancy'));
    }

    public function update(Request $request, JobVacancy $vacancy)
    {
        $vacancy->update($this->validated($request));
        CacheHelper::clearContent();
        return redirect()->route('admin.vacancies.index')
                         ->with('success', 'Job vacancy updated successfully!');
    }

    public function destroy(JobVacancy $vacancy)
    {
        $vacancy->delete();
        CacheHelper::clearContent();
        return back()->with('success', 'Vacancy deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'            => 'required|string|max:255',
            'department'       => 'required|string|max:255',
            'type'             => 'required|in:Full-time,Part-time,Contract',
            'location'         => 'nullable|string|max:255',
            'requirements'     => 'required|string',
            'responsibilities' => 'nullable|string',
            'qualifications'   => 'nullable|string',
            'salary_range'     => 'nullable|string|max:100',
            'deadline'         => 'nullable|date',
            'vacancies_count'  => 'integer|min:1',
            'is_active'        => 'boolean',
            'sort_order'       => 'integer',
        ]);
    }
}
