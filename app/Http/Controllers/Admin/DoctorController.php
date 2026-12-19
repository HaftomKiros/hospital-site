<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    public function index()
    {
        return view('admin.doctors.index', [
            'doctors' => Doctor::with('department')->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.doctors.form', [
            'doctor'      => null,
            'departments' => Department::active()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->handleImage($request, $this->validated($request));
        Doctor::create($data);
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor added successfully!');
    }

    public function edit(Doctor $doctor)
    {
        return view('admin.doctors.form', [
            'doctor'      => $doctor,
            'departments' => Department::active()->get(),
        ]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $this->handleImage($request, $this->validated($request), $doctor->image);
        $doctor->update($data);
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated successfully!');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return back()->with('success', 'Doctor deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'name'          => 'required|string|max:255',
            'specialty'     => 'required|string|max:255',
            'specialty_am'  => 'nullable|string|max:255',
            'specialty_ti'  => 'nullable|string|max:255',
            'experience'    => 'nullable|string|max:100',
            'bio'           => 'nullable|string',
            'bio_am'        => 'nullable|string',
            'bio_ti'        => 'nullable|string',
            'email'         => 'nullable|email',
            'phone'         => 'nullable|string|max:30',
            'is_available'  => 'boolean',
            'is_active'     => 'boolean',
            'sort_order'    => 'integer',
            'image_url'     => 'nullable|url|max:500',
        ]);
    }

    private function handleImage(Request $request, array $data, ?string $existing = null): array
    {
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('doctors', 'public');
            $data['image'] = Storage::url($path);
        } elseif (!empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        } else {
            $data['image'] = $existing;
        }
        unset($data['image_url']);
        return $data;
    }
}
