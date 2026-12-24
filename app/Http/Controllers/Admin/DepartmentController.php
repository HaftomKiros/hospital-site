<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\CacheHelper;
use App\Helpers\StorageHelper;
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
        $data = $this->handleImage($request, $this->validated($request));
        Department::create($data);
        CacheHelper::clearContent();
        return redirect()->route('admin.departments.index')->with('success', 'Department created successfully!');
    }

    public function edit(Department $department)
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $this->handleImage($request, $this->validated($request), $department->image);
        $department->update($data);
        CacheHelper::clearContent();
        return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully!');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        CacheHelper::clearContent();
        return back()->with('success', 'Department deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'icon'             => 'nullable|string|max:20',
            'title'            => 'required|string|max:255',
            'title_am'         => 'nullable|string|max:255',
            'title_ti'         => 'nullable|string|max:255',
            'description'      => 'required|string',
            'description_am'   => 'nullable|string',
            'description_ti'   => 'nullable|string',
            'image_url'        => 'nullable|max:500',
            'head_doctor'      => 'nullable|string|max:255',
            'services_offered' => 'nullable|string|max:500',
            'sort_order'       => 'integer',
            'is_active'        => 'boolean',
        ]);
    }

    private function handleImage(Request $request, array $data, ?string $existing = null): array
    {
        if ($request->hasFile('image_file')) {
            $data['image'] = StorageHelper::storePublic($request->file('image_file'), 'departments');
        } elseif (!empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        } else {
            $data['image'] = $existing;
        }
        unset($data['image_url']);
        return $data;
    }
}
