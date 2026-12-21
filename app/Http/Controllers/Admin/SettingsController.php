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
        $data = $request->except(['_token', '_method', 'site_logo_file', 'site_favicon_file',
            'hero_slide1_image_file', 'hero_slide2_image_file', 'hero_slide3_image_file']);

        // Handle logo upload
        if ($request->hasFile('site_logo_file') && $request->file('site_logo_file')->isValid()) {
            $data['site_logo'] = StorageHelper::storePublic($request->file('site_logo_file'), 'branding');
        }

        // Handle favicon upload
        if ($request->hasFile('site_favicon_file') && $request->file('site_favicon_file')->isValid()) {
            $data['site_favicon'] = StorageHelper::storePublic($request->file('site_favicon_file'), 'branding');
        }

        // Handle slider image uploads
        foreach ([1, 2, 3, 4, 5] as $n) {
            $field = "hero_slide{$n}_image_file";
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $data["hero_slide{$n}_image"] = StorageHelper::storePublic($request->file($field), 'slides');
            }
        }

        foreach ($data as $key => $value) {
            SiteSetting::set($key, $value ?? '');
        }

        return back()->with('success', 'Settings saved successfully!');
    }
}
