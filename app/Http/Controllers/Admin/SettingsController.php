<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\StorageHelper;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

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

        // Handle logo upload
        if ($request->hasFile('site_logo_file') && $request->file('site_logo_file')->isValid()) {
            $data['site_logo'] = StorageHelper::storePublic($request->file('site_logo_file'), 'branding');
        }

        // Handle favicon upload
        if ($request->hasFile('site_favicon_file') && $request->file('site_favicon_file')->isValid()) {
            $data['site_favicon'] = StorageHelper::storePublic($request->file('site_favicon_file'), 'branding');
        }

        foreach ($data as $key => $value) {
            SiteSetting::set($key, $value ?? '');
        }

        return back()->with('success', 'Settings saved successfully!');
    }
}
