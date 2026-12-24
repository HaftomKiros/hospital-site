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
            'hero_slide1_image_file', 'hero_slide2_image_file', 'hero_slide3_image_file',
            'hero_slide4_image_file', 'hero_slide5_image_file',
            'hero_slide1_mobile_file', 'hero_slide2_mobile_file', 'hero_slide3_mobile_file',
            'hero_slide4_mobile_file', 'hero_slide5_mobile_file',
            'about_image_file', 'director_image_file']);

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
            if ($request->hasFile("hero_slide{$n}_image_file") && $request->file("hero_slide{$n}_image_file")->isValid()) {
                $data["hero_slide{$n}_image"] = StorageHelper::storePublic($request->file("hero_slide{$n}_image_file"), 'slides');
            }
            if ($request->hasFile("hero_slide{$n}_mobile_file") && $request->file("hero_slide{$n}_mobile_file")->isValid()) {
                $data["hero_slide{$n}_mobile"] = StorageHelper::storePublic($request->file("hero_slide{$n}_mobile_file"), 'slides');
            }
        }

        // Handle about image upload
        if ($request->hasFile('about_image_file') && $request->file('about_image_file')->isValid()) {
            $data['about_image'] = StorageHelper::storePublic($request->file('about_image_file'), 'about');
        }

        // Handle director photo upload
        if ($request->hasFile('director_image_file') && $request->file('director_image_file')->isValid()) {
            $data['director_image'] = StorageHelper::storePublic($request->file('director_image_file'), 'about');
        }

        foreach ($data as $key => $value) {
            SiteSetting::set($key, $value ?? '');
        }

        // Clear settings cache so changes appear immediately
        \Illuminate\Support\Facades\Cache::forget('site_settings');

        return back()->with('success', 'Settings saved successfully!');
    }
}
