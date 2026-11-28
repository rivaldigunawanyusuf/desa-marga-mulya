<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProductController extends Controller
{
    public function index(Request $request): View
    {
        $profile = VillageProfile::firstOrFail();
        $activeSector = $request->query('sektor');
        $activeStatus = $request->query('status');

        $products = Product::query()
            ->whereIn('sector', ['umkm', 'pesisir'])
            ->when(
                $activeSector && in_array($activeSector, ['umkm', 'pesisir'], true),
                fn ($q) => $q->where('sector', $activeSector)
            )
            ->when(
                $activeStatus && array_key_exists($activeStatus, Product::STATUSES),
                fn ($q) => $q->where('status', $activeStatus)
            )
            ->orderByRaw("CASE WHEN sector = 'umkm' THEN 0 ELSE 1 END")
            ->orderByDesc('is_featured')
            ->get();

        return view('public.products.index', [
            'profile' => $profile,
            'products' => $products,
            'sectors' => [
                'umkm' => 'UMKM Warga',
                'pesisir' => 'Pesisir & Tambak',
            ],
            'statuses' => Product::STATUSES,
            'activeSector' => $activeSector,
            'activeStatus' => $activeStatus,
        ]);
    }
}
