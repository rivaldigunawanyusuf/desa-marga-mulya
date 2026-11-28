<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\SlugHelper;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('kategori');
        $status = $request->query('status');

        $products = Product::query()
            ->when($category && array_key_exists($category, Product::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->when($status && array_key_exists($status, Product::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest('is_featured')
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Product::CATEGORIES,
            'statuses' => Product::STATUSES,
            'activeCategory' => $category,
            'activeStatus' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'sector' => 'bumdes',
                'category' => 'pertanian',
                'status' => 'tersedia',
                'unit' => 'kg',
            ]),
            'sectors' => Product::SECTORS,
            'categories' => Product::CATEGORIES,
            'statuses' => Product::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = SlugHelper::unique(Product::class, $validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = UploadHelper::storePublicFile($request->file('image'), 'products');
        }

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Komoditas atau produk desa berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'sectors' => Product::SECTORS,
            'categories' => Product::CATEGORIES,
            'statuses' => Product::STATUSES,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = SlugHelper::unique(Product::class, $validated['name'], $product->id);

        if ($request->hasFile('image')) {
            $oldImage = $product->image;
            $validated['image'] = UploadHelper::storePublicFile($request->file('image'), 'products');
            UploadHelper::deleteUploadedFile($oldImage);
        } elseif ($request->boolean('remove_image')) {
            UploadHelper::deleteUploadedFile($product->image);
            $validated['image'] = null;
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Data komoditas atau produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        UploadHelper::deleteUploadedFile($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus dari etalase desa.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'sector' => ['nullable', 'in:bumdes,umkm,pesisir'],
            'category' => ['required', 'in:pertanian,peternakan,umkm'],
            'description' => ['required', 'string', 'max:2000'],
            'price_info' => ['required', 'string', 'max:200'],
            'estimated_price' => ['nullable', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'harvest_info' => ['nullable', 'string', 'max:200'],
            'verification_label' => ['nullable', 'string', 'max:160'],
            'status' => ['required', 'in:tersedia,panen_segera,masa_tanam,habis'],
            'seller_name' => ['required', 'string', 'max:140'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_alt' => ['nullable', 'string', 'max:200'],
        ], [
            'name.required' => 'Nama komoditas atau produk wajib diisi.',
            'category.required' => 'Kategori produk wajib dipilih.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price_info.required' => 'Informasi harga wajib diisi.',
            'unit.required' => 'Satuan produk wajib diisi (misal: kg, butir, ikat).',
            'status.required' => 'Status ketersediaan wajib dipilih.',
            'seller_name.required' => 'Nama pengelola atau penjual wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp pengelola wajib diisi.',
            'image.image' => 'Foto produk harus berupa file gambar.',
            'image.mimes' => 'Foto produk harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto produk maksimal 4 MB.',
        ]);

        $validated['sector'] = $validated['sector'] ?? ($validated['category'] === 'umkm' ? 'umkm' : 'bumdes');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_current_offer'] = $request->boolean('is_current_offer');

        return $validated;
    }
}
