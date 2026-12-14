<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WebsiteSettingRequest;
use App\Models\WebsiteSetting;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class WebsiteSettingController extends Controller
{
    /**
     * Tampilkan halaman setting
     */
    public function index()
    {
        $setting = WebsiteSetting::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Nama Kampus',
            ]
        );

        return view('admin.website-settings.index', compact('setting'));
    }

    /**
     * Update data setting
     */
    public function update(WebsiteSettingRequest $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'logo', 'Logo Website', 10)) {
            return back()->withInput()->withErrors(['logo' => $err]);
        }
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'favicon', 'Favicon Website', 5)) {
            return back()->withInput()->withErrors(['favicon' => $err]);
        }

        $setting = WebsiteSetting::firstOrCreate(['id' => 1]);

        $data = $request->validated();

        // =========================
        // UPLOAD LOGO
        // =========================
        if ($request->hasFile('logo')) {
            try {
                $data['logo'] = PublicStorageHelper::replacePublic(
                    $request->file('logo'),
                    'website/logo',
                    $setting->logo,
                    'Logo Website',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
            }
        }

        // =========================
        // UPLOAD FAVICON
        // =========================
        if ($request->hasFile('favicon')) {
            try {
                $data['favicon'] = PublicStorageHelper::replacePublic(
                    $request->file('favicon'),
                    'website/favicon',
                    $setting->favicon,
                    'Favicon Website',
                    5
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['favicon' => $e->getMessage()]);
            }
        }

        // =========================
        // UPDATE DATA
        // =========================
        $setting->update($data);

        return redirect()
            ->route('admin.website-settings.index')
            ->with('success', 'Website setting berhasil diperbarui');
    }

    /**
     * Tampilkan halaman setting beranda
     */
    public function homepageIndex()
    {
        $setting = WebsiteSetting::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Nama Kampus',
            ]
        );

        return view('admin.website-settings.homepage', compact('setting'));
    }

    /**
     * Update data setting beranda
     */
    public function homepageUpdate(Request $request)
    {
        $data = $request->validate([
            'cta_pmb_title' => 'required|string|max:255',
            'cta_pmb_text' => 'nullable|string',
            'cta_pmb_link_register' => 'nullable|string|max:255',
            'cta_pmb_link_info' => 'nullable|string|max:255',
        ], [
            'cta_pmb_title.required' => 'Judul Utama Ajakan PMB wajib diisi.',
        ]);

        $setting = WebsiteSetting::firstOrCreate(
            ['id' => 1],
            ['site_name' => 'Nama Kampus']
        );

        $setting->update($data);

        return redirect()
            ->route('admin.homepage-settings.index')
            ->with('success', 'Pengaturan beranda berhasil diperbarui');
    }
}
