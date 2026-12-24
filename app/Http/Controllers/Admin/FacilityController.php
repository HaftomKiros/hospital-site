<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\CacheHelper;
use App\Helpers\StorageHelper;
use App\Models\Facility;
use Illuminate\Http\Request;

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
        CacheHelper::clearContent();
        return redirect()->route('admin.facilities.index')->with('success', 'Facility added successfully!');
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $data = $this->handleImage($request, $this->validated($request), $facility->image);
        $facility->update($data);
        CacheHelper::clearContent();
        return redirect()->route('admin.facilities.index')->with('success', 'Facility updated successfully!');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        CacheHelper::clearContent();
        return back()->with('success', 'Facility deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'icon'           => 'nullable|string|max:20',
            'title'          => 'required|string|max:255',
            'title_am'       => 'nullable|string|max:255',
            'title_ti'       => 'nullable|string|max:255',
            'description'    => 'required|string',
            'description_am' => 'nullable|string',
            'description_ti' => 'nullable|string',
            'image_url'      => 'nullable|max:500',
            'sort_order'     => 'integer',
            'is_active'      => 'boolean',
        ]);
    }

    private function handleImage(Request $request, array $data, ?string $existing = null): array
    {
        if ($request->hasFile('image_file')) {
            $data['image'] = StorageHelper::storePublic($request->file('image_file'), 'facilities');
        } elseif (!empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        } else {
            $data['image'] = $existing;
        }
        unset($data['image_url']);
        return $data;
    }
}
