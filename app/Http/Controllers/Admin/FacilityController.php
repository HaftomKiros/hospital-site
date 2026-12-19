<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index()
    {
        return view('admin.facilities.index', ['facilities' => Facility::orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.facilities.form', ['facility' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->handleImage($request, $this->validated($request));
        Facility::create($data);
        return redirect()->route('admin.facilities.index')->with('success', 'Department added successfully!');
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $data = $this->handleImage($request, $this->validated($request), $facility->image);
        $facility->update($data);
        return redirect()->route('admin.facilities.index')->with('success', 'Department updated successfully!');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return back()->with('success', 'Department deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'icon'           => 'nullable|string|max:10',
            'title'          => 'required|string|max:255',
            'title_am'       => 'nullable|string|max:255',
            'title_ti'       => 'nullable|string|max:255',
            'description'    => 'required|string',
            'description_am' => 'nullable|string',
            'description_ti' => 'nullable|string',
            'image_url'      => 'nullable|url|max:500',
            'sort_order'     => 'integer',
            'is_active'      => 'boolean',
        ]);
    }

    private function handleImage(Request $request, array $data, ?string $existing = null): array
    {
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('facilities', 'public');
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
