<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VillageProfileController extends Controller
{
    public function edit(): View
    {
        $profile = VillageProfile::firstOrFail();

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = VillageProfile::firstOrFail();

        $validated = $request->validate([
            'village_name' => ['required', 'string', 'max:120'],
            'subdistrict_name' => ['required', 'string', 'max:120'],
            'regency_name' => ['required', 'string', 'max:120'],
            'province_name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:220'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'hero_media_type' => ['required', 'in:photo,video'],
            'hero_media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm', 'max:15360'],
            'hero_video' => ['nullable', 'file', 'mimes:mp4,webm', 'max:15360'],
            'history' => ['required', 'string'],
            'vision' => ['required', 'string', 'max:1000'],
            'mission' => ['required', 'string'],
            'geographic_info' => ['required', 'string'],
            'kampung_list' => ['required', 'string', 'max:255'],
            'area_size' => ['required', 'string', 'max:60'],
            'adm4_code' => ['nullable', 'string', 'max:30'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'official_website_url' => ['nullable', 'url', 'max:255'],
            'area_bps_km2' => ['nullable', 'string', 'max:120'],
            'area_monografi_ha' => ['nullable', 'string', 'max:120'],
            'area_podes_km2' => ['nullable', 'string', 'max:120'],
            'population' => ['required', 'integer', 'min:0'],
            'population_bps' => ['nullable', 'integer', 'min:0'],
            'population_bps_note' => ['nullable', 'string', 'max:180'],
            'male_population' => ['nullable', 'integer', 'min:0'],
            'female_population' => ['nullable', 'integer', 'min:0'],
            'rw_count' => ['required', 'integer', 'min:0', 'max:999'],
            'rt_count' => ['required', 'integer', 'min:0', 'max:9999'],
            'farmer_count' => ['required', 'integer', 'min:0'],
            'stats_source_note' => ['required', 'string', 'max:400'],
            'idm_year' => ['nullable', 'integer', 'min:2020', 'max:2099'],
            'idm_status' => ['nullable', 'string', 'max:60'],
            'idm_score' => ['nullable', 'string', 'max:30'],
            'bumdes_name' => ['required', 'string', 'max:150'],
            'bumdes_leader' => ['nullable', 'string', 'max:120'],
            'bumdes_whatsapp' => ['nullable', 'string', 'max:30'],
            'bumdes_description' => ['required', 'string', 'max:1500'],
            'bumdes_case_summary' => ['nullable', 'string', 'max:2000'],
            'poktan_info' => ['required', 'string', 'max:1500'],
            'field_quote' => ['nullable', 'string', 'max:1000'],
            'field_quote_attribution' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'operating_hours' => ['required', 'string', 'max:160'],
            'weekend_note' => ['required', 'string', 'max:200'],
            'transport_note' => ['required', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'contact_note' => ['nullable', 'string', 'max:350'],
            'maps_embed_url' => ['nullable', 'url', 'max:1000'],
            'footer_about' => ['required', 'string', 'max:500'],
            'seo_meta_title' => ['nullable', 'string', 'max:70'],
            'seo_meta_description' => ['nullable', 'string', 'max:170'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'url' => 'Format URL harus valid (diawali https://).',
            'hero_media.mimes' => 'Media utama harus berformat JPG, PNG, WebP, MP4, atau WebM.',
            'hero_media.max' => 'Ukuran media utama maksimal 15 MB.',
            'hero_video.mimes' => 'Video profil harus berformat MP4 atau WebM.',
            'hero_video.max' => 'Ukuran video profil maksimal 15 MB.',
        ]);

        if ($request->hasFile('hero_media')) {
            $oldMedia = $profile->hero_media;
            $validated['hero_media'] = UploadHelper::storePublicFile($request->file('hero_media'), 'hero');
            UploadHelper::deleteUploadedFile($oldMedia);
        } else {
            unset($validated['hero_media']);
        }

        if ($request->hasFile('hero_video')) {
            $oldVideo = $profile->hero_video;
            $validated['hero_video'] = UploadHelper::storePublicFile($request->file('hero_video'), 'hero');
            UploadHelper::deleteUploadedFile($oldVideo);
        } else {
            unset($validated['hero_video']);
        }

        $validated['ai_enabled'] = $request->boolean('ai_enabled');

        $profile->update($validated);

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil, data sumber, SEO, dan pengaturan Sahabat Mulya berhasil diperbarui.');
    }
}
