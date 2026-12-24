<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\CacheHelper;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.testimonials.form', ['testimonial' => null]);
    }

    public function store(Request $request)
    {
        Testimonial::create($this->validated($request));
        CacheHelper::clearContent();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully!');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $testimonial->update($this->validated($request));
        CacheHelper::clearContent();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully!');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        CacheHelper::clearContent();
        return back()->with('success', 'Testimonial deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'       => 'required|string|max:255',
            'role'       => 'nullable|string|max:100',
            'role_am'    => 'nullable|string|max:100',
            'role_ti'    => 'nullable|string|max:100',
            'rating'     => 'required|integer|min:1|max:5',
            'content'    => 'required|string',
            'content_am' => 'nullable|string',
            'content_ti' => 'nullable|string',
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ]);
    }
}
