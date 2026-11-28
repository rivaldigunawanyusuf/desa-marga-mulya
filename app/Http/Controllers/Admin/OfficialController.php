<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Official;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficialController extends Controller
{
    public const DEPARTMENTS = [
        'Pemerintahan Desa',
        'Pelayanan & Administrasi',
        'BUMDes',
        'Kelompok Tani & Gapoktan',
        'Lembaga Desa',
    ];

    public function index(): View
    {
        $officials = Official::ordered()->get();

        return view('admin.officials.index', compact('officials'));
    }

    public function create(): View
    {
        return view('admin.officials.form', [
            'official' => new Official(['is_active' => true, 'sort_order' => 1]),
            'departments' => self::DEPARTMENTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        if ($request->hasFile('photo')) {
            $validated['photo'] = UploadHelper::storePublicFile($request->file('photo'), 'officials');
        }

        Official::create($validated);

        return redirect()
            ->route('admin.officials.index')
            ->with('success', 'Data perangkat atau pengurus desa berhasil ditambahkan.');
    }

    public function edit(Official $official): View
    {
        return view('admin.officials.form', [
            'official' => $official,
            'departments' => self::DEPARTMENTS,
        ]);
    }

    public function update(Request $request, Official $official): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        if ($request->hasFile('photo')) {
            $oldPhoto = $official->photo;
            $validated['photo'] = UploadHelper::storePublicFile($request->file('photo'), 'officials');
            UploadHelper::deleteUploadedFile($oldPhoto);
        } elseif ($request->boolean('remove_photo')) {
            UploadHelper::deleteUploadedFile($official->photo);
            $validated['photo'] = null;
        }

        $official->update($validated);

        return redirect()
            ->route('admin.officials.index')
            ->with('success', 'Data perangkat desa berhasil diperbarui.');
    }

    public function destroy(Official $official): RedirectResponse
    {
        UploadHelper::deleteUploadedFile($official->photo);
        $official->delete();

        return redirect()
            ->route('admin.officials.index')
            ->with('success', 'Data perangkat desa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:160'],
            'department' => ['required', 'string', 'max:120'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'name.required' => 'Nama perangkat atau pengurus wajib diisi.',
            'position.required' => 'Jabatan wajib diisi.',
            'department.required' => 'Bidang wajib dipilih.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
