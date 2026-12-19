<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('admin.departments.index', [
            'departments' => Department::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.departments.form', ['department' => null]);
    }

    public function store(Request $request)
    {
        Department::create($this->validated($request));
        return redirect()->route('admin.departments.index')
                         ->with('success', 'Department created successfully!');
    }

    public function edit(Department $department)
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validated($request));
        return redirect()->route('admin.departments.index')
                         ->with('success', 'Department updated successfully!');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return back()->with('success', 'Department deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'icon'               => 'nullable|string|max:10',
            'title'              => 'required|string|max:255',
            'title_am'           => 'nullable|string|max:255',
            'title_ti'           => 'nullable|string|max:255',
            'description'        => 'required|string',
            'description_am'     => 'nullable|string',
            'description_ti'     => 'nullable|string',
            'image'              => 'nullable|url|max:500',
            'head_doctor'        => 'nullable|string|max:255',
            'services_offered'   => 'nullable|string|max:500',
            'sort_order'         => 'integer',
            'is_active'          => 'boolean',
        ]);
    }
}
