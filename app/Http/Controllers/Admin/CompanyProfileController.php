<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function edit(): View
    {
        $profile = CompanyProfile::query()->first() ?? CompanyProfile::current();

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about' => ['required', 'string'],
            'goal' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
        ], [
            'about.required' => 'Deskripsi Tentang Perusahaan wajib diisi.',
            'goal.required' => 'Tujuan Perusahaan wajib diisi.',
            'vision.required' => 'Visi Perusahaan wajib diisi.',
            'mission.required' => 'Misi Perusahaan wajib diisi.',
        ]);

        $profile = CompanyProfile::query()->first();

        if ($profile) {
            $profile->update($validated);
        } else {
            CompanyProfile::create($validated);
        }

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
