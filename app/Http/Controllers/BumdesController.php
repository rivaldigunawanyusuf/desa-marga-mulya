<?php

namespace App\Http\Controllers;

use App\Models\BuyerInquiry;
use App\Models\CommodityPrice;
use App\Models\Post;
use App\Models\Product;
use App\Models\VillageProfile;
use App\Support\TextHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BumdesController extends Controller
{
    public function index(): View
    {
        $profile = VillageProfile::firstOrFail();

        $bumdesProducts = Product::query()
            ->where('sector', 'bumdes')
            ->orderByDesc('is_featured')
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 WHEN status = 'panen_segera' THEN 1 WHEN status = 'masa_tanam' THEN 2 ELSE 3 END")
            ->get();

        $calculatorCommodities = CommodityPrice::where('is_calculator_enabled', true)
            ->orderBy('sort_order')
            ->get();

        $relatedEducation = Post::published()
            ->where('category', 'edukasi')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.bumdes', [
            'profile' => $profile,
            'bumdesProducts' => $bumdesProducts,
            'calculatorCommodities' => $calculatorCommodities,
            'relatedEducation' => $relatedEducation,
        ]);
    }

    public function show(string $slug): RedirectResponse
    {
        $product = Product::query()
            ->where('sector', 'bumdes')
            ->where('slug', $slug)
            ->firstOrFail();

        return redirect(route('bumdes.index').'#produk-'.$product->slug, 301);
    }

    public function storeInquiry(Request $request): RedirectResponse
    {
        if (filled($request->input('website_url'))) {
            return redirect(route('bumdes.index').'#permintaan-pembelian')
                ->with('inquiry_success', 'Permintaan pembelian Anda telah diterima oleh sistem BUMDes.');
        }

        $validated = $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'commodity_name' => ['required', 'string', 'max:150'],
            'buyer_name' => ['required', 'string', 'max:120'],
            'buyer_institution' => ['nullable', 'string', 'max:140'],
            'buyer_whatsapp' => [
                'required',
                'string',
                'max:40',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! TextHelper::isValidIndonesianWhatsapp((string) $value)) {
                        $fail('Nomor WhatsApp tidak valid. Gunakan nomor aktif Indonesia diawali 08 atau 628 (9 s.d. 14 digit angka).');
                    }
                },
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'unit' => ['required', 'string', 'max:20'],
            'target_moisture' => ['nullable', 'numeric', 'min:5', 'max:40'],
            'needed_date' => ['nullable', 'string', 'max:100'],
            'delivery_location' => ['required', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'commodity_name.required' => 'Nama komoditas yang diminati wajib diisi.',
            'buyer_name.required' => 'Nama lengkap pembeli wajib diisi.',
            'buyer_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi agar pengurus dapat menindaklanjuti.',
            'quantity.required' => 'Perkiraan jumlah kebutuhan wajib diisi.',
            'quantity.min' => 'Jumlah kebutuhan minimal 1 satuan.',
            'quantity.max' => 'Jumlah kebutuhan maksimal 1.000.000 satuan per permintaan.',
            'delivery_location.required' => 'Lokasi atau kecamatan tujuan pengiriman wajib diisi.',
        ]);

        if (! empty($validated['product_id'])) {
            $product = Product::find($validated['product_id']);
            if ($product && trim($validated['commodity_name']) === '') {
                $validated['commodity_name'] = $product->name;
            }
        }

        $validated['status'] = 'baru';
        $inquiry = BuyerInquiry::create($validated);

        $ticketNumber = sprintf('#BMD-%s-%04d', now('Asia/Jakarta')->format('Ym'), $inquiry->id);

        return redirect(route('bumdes.index').'#permintaan-pembelian')
            ->with('inquiry_ticket', $ticketNumber)
            ->with('inquiry_success', "Permintaan Anda tercatat dengan nomor tiket {$ticketNumber}. Pengurus BUMDes Cipta Mulya Bersih akan mengecek stok panen dan menghubungi WhatsApp Anda dalam 1 s.d. 2 hari kerja.");
    }
}
