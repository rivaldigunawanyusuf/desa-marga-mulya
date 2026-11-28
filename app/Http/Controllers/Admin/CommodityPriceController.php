<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommodityPrice;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommodityPriceController extends Controller
{
    public function index(): View
    {
        $prices = CommodityPrice::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.commodity-prices.index', compact('prices'));
    }

    public function create(): View
    {
        return view('admin.commodity-prices.form', [
            'price' => new CommodityPrice([
                'unit' => 'kg',
                'dry_standard_moisture' => 14.0,
                'default_initial_moisture' => 20.0,
                'is_calculator_enabled' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = SlugHelper::unique(CommodityPrice::class, $validated['commodity_name']);
        CommodityPrice::create($validated);

        return redirect()->route('admin.commodity-prices.index')->with('success', 'Komoditas acuan harga & kalkulator berhasil ditambahkan.');
    }

    public function edit(CommodityPrice $commodityPrice): View
    {
        return view('admin.commodity-prices.form', [
            'price' => $commodityPrice,
        ]);
    }

    public function update(Request $request, CommodityPrice $commodityPrice): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = SlugHelper::unique(CommodityPrice::class, $validated['commodity_name'], $commodityPrice->id);
        $commodityPrice->update($validated);

        return redirect()->route('admin.commodity-prices.index')->with('success', 'Harga acuan komoditas berhasil diperbarui.');
    }

    public function destroy(CommodityPrice $commodityPrice): RedirectResponse
    {
        $commodityPrice->delete();

        return redirect()->route('admin.commodity-prices.index')->with('success', 'Data harga acuan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'commodity_name' => ['required', 'string', 'max:140'],
            'unit' => ['required', 'string', 'max:20'],
            'dry_price_per_kg' => ['required', 'integer', 'min:0'],
            'dry_standard_moisture' => ['required', 'numeric', 'min:1', 'max:80'],
            'dry_buyer_label' => ['required', 'string', 'max:160'],
            'wet_price_per_kg' => ['nullable', 'integer', 'min:0'],
            'wet_moisture_range' => ['nullable', 'string', 'max:140'],
            'secondary_price_per_kg' => ['nullable', 'integer', 'min:0'],
            'secondary_label' => ['nullable', 'string', 'max:140'],
            'default_initial_moisture' => ['required', 'numeric', 'min:1', 'max:85'],
            'source_authority' => ['required', 'string', 'max:200'],
            'effective_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $validated['is_calculator_enabled'] = $request->boolean('is_calculator_enabled');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
