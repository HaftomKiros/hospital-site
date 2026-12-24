<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\CacheHelper;
use App\Models\Department;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services    = Service::with('department')->orderBy('sort_order')->get();
        $departments = Department::active()->get();
        return view('admin.services.index', compact('services', 'departments'));
    }

    public function create()
    {
        $departments = Department::active()->get();
        return view('admin.services.form', ['service' => null, 'departments' => $departments]);
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));
        CacheHelper::clearContent();
        return redirect()->route('admin.services.index')->with('success', 'Service added successfully!');
    }

    public function edit(Service $service)
    {
        $departments = Department::active()->get();
        return view('admin.services.form', compact('service', 'departments'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));
        CacheHelper::clearContent();
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        CacheHelper::clearContent();
        return back()->with('success', 'Service deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'department_id'  => 'nullable|exists:departments,id',
            'icon'           => 'nullable|string|max:20',
            'title'          => 'required|string|max:255',
            'title_am'       => 'nullable|string|max:255',
            'title_ti'       => 'nullable|string|max:255',
            'description'    => 'required|string',
            'description_am' => 'nullable|string',
            'description_ti' => 'nullable|string',
            'sort_order'     => 'integer',
            'is_active'      => 'boolean',
        ]);
    }
}
