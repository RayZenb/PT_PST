<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\PublicFileStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $setting = SiteSetting::query()->first() ?? SiteSetting::current();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'address' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'url:http,https', 'max:255'],
            'linkedin' => ['nullable', 'url:http,https', 'max:255'],
            'facebook' => ['nullable', 'url:http,https', 'max:255'],
            'youtube' => ['nullable', 'url:http,https', 'max:255'],
        ], [
            'company_name.required' => 'Nama perusahaan wajib diisi.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'email.email' => 'Format email perusahaan tidak valid.',
            'instagram.url' => 'Tautan Instagram harus berupa URL yang valid (diawali http:// atau https://).',
            'linkedin.url' => 'Tautan LinkedIn harus berupa URL yang valid (diawali http:// atau https://).',
            'facebook.url' => 'Tautan Facebook harus berupa URL yang valid (diawali http:// atau https://).',
            'youtube.url' => 'Tautan YouTube harus berupa URL yang valid (diawali http:// atau https://).',
        ]);

        $setting = SiteSetting::query()->first();
        $logoPath = $setting?->logo;

        if ($request->boolean('remove_logo')) {
            PublicFileStorage::deleteIfManaged($logoPath);
            $logoPath = null;
        }

        if ($request->hasFile('logo')) {
            PublicFileStorage::deleteIfManaged($logoPath);
            $logoPath = PublicFileStorage::store($request->file('logo'), 'settings');
        }

        $payload = [
            'logo' => $logoPath,
            'company_name' => trim($validated['company_name']),
            'address' => $validated['address'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'linkedin' => $validated['linkedin'] ?? null,
            'facebook' => $validated['facebook'] ?? null,
            'youtube' => $validated['youtube'] ?? null,
        ];

        if ($setting) {
            $setting->update($payload);
        } else {
            SiteSetting::create($payload);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan informasi website berhasil diperbarui.');
    }
}
