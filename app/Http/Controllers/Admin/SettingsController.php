<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => VillageSetting::query()->first(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'village_name' => ['required', 'string', 'max:150'],
            'village_code' => ['nullable', 'string', 'max:50'],
            'district' => ['nullable', 'string', 'max:150'],
            'regency' => ['nullable', 'string', 'max:150'],
            'province' => ['nullable', 'string', 'max:150'],
            'office_address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $settings = VillageSetting::query()->first();
        $logoPath = $request->file('logo')?->store('village', 'local');
        if ($logoPath && $settings && filled($settings->logo)) {
            Storage::disk('local')->delete($settings->logo);
        }

        $values = collect($validated)->except('logo')->all();
        if ($logoPath) {
            $values['logo'] = $logoPath;
        }

        if ($settings) {
            $settings->update($values);
        } else {
            VillageSetting::create($values);
        }

        return back()->with('status', 'Pengaturan desa berhasil disimpan.');
    }
}
