<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FarmerGroup;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerGroupController extends Controller
{
    public function index(): View
    {
        $groups = FarmerGroup::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.farmer-groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('admin.farmer-groups.form', [
            'group' => new FarmerGroup([
                'institution_type' => 'poktan',
                'verification_status' => 'perlu_verifikasi',
                'is_active' => true,
            ]),
            'types' => FarmerGroup::TYPES,
            'verifications' => FarmerGroup::VERIFICATIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = SlugHelper::unique(FarmerGroup::class, $validated['name']);
        FarmerGroup::create($validated);

        return redirect()->route('admin.farmer-groups.index')->with('success', 'Data kelompok tani berhasil ditambahkan.');
    }

    public function edit(FarmerGroup $farmerGroup): View
    {
        return view('admin.farmer-groups.form', [
            'group' => $farmerGroup,
            'types' => FarmerGroup::TYPES,
            'verifications' => FarmerGroup::VERIFICATIONS,
        ]);
    }

    public function update(Request $request, FarmerGroup $farmerGroup): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = SlugHelper::unique(FarmerGroup::class, $validated['name'], $farmerGroup->id);
        $farmerGroup->update($validated);

        return redirect()->route('admin.farmer-groups.index')->with('success', 'Data kelompok tani berhasil diperbarui.');
    }

    public function destroy(FarmerGroup $farmerGroup): RedirectResponse
    {
        $farmerGroup->delete();

        return redirect()->route('admin.farmer-groups.index')->with('success', 'Data kelompok tani berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'institution_type' => ['required', 'in:poktan,gapoktan,unit_bumdes'],
            'kampung_area' => ['required', 'string', 'max:160'],
            'commodities' => ['required', 'string', 'max:200'],
            'land_area_ha' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'area_source_note' => ['required', 'string', 'max:255'],
            'leader_name' => ['nullable', 'string', 'max:120'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'planting_calendar' => ['nullable', 'string', 'max:1000'],
            'estimated_harvest_tons' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'current_stock_tons' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'harvest_season_note' => ['nullable', 'string', 'max:255'],
            'verification_status' => ['required', 'in:terverifikasi,perlu_verifikasi'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $validated['is_contact_public'] = $request->boolean('is_contact_public');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
