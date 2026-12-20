<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings', [
            'settings' => SiteSetting::getAllAsArray(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'site_logo_file', 'site_favicon_file']);

        // Handle logo upload — file takes priority over URL field
        if ($request->hasFile('site_logo_file') && $request->file('site_logo_file')->isValid()) {
            $path = $request->file('site_logo_file')->store('branding', 'public');
            $data['site_logo'] = asset('storage/' . $path);
        }

        // Handle favicon upload — file takes priority over URL field
        if ($request->hasFile('site_favicon_file') && $request->file('site_favicon_file')->isValid()) {
            $path = $request->file('site_favicon_file')->store('branding', 'public');
            $data['site_favicon'] = asset('storage/' . $path);
        }

        foreach ($data as $key => $value) {
            SiteSetting::set($key, $value ?? '');
        }

        return back()->with('success', 'Settings saved successfully!');
    }
}
