<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = CompanySetting::allMapped();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = array_keys(CompanySetting::defaults());

        $rules = [];
        foreach ($keys as $key) {
            if ($key === 'facility_image') {
                continue;
            }
            $rules[$key] = 'nullable|string|max:2000';
        }
        $rules['facility_image_file'] = 'nullable|image|max:5120';

        $validated = $request->validate($rules);

        foreach ($keys as $key) {
            if ($key === 'facility_image') {
                continue;
            }
            if (array_key_exists($key, $validated)) {
                CompanySetting::setVal($key, $validated[$key] ?? '');
            }
        }

        if ($request->hasFile('facility_image_file')) {
            $path = $request->file('facility_image_file')->store('uploads/site', 'public');
            CompanySetting::setVal('facility_image', 'storage/' . $path);
        }

        CompanySetting::clearCache();

        return back()->with('success', 'Profil perusahaan dan pengaturan situs berhasil diperbarui.');
    }
}

