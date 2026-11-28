<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuyerInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuyerInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $inquiries = BuyerInquiry::with('product')
            ->when($status && array_key_exists($status, BuyerInquiry::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'statuses' => BuyerInquiry::STATUSES,
            'activeStatus' => $status,
        ]);
    }

    public function show(BuyerInquiry $inquiry): View
    {
        $inquiry->load('product');

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'statuses' => BuyerInquiry::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, BuyerInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inquiry->update($validated);

        return redirect()
            ->route('admin.inquiries.show', $inquiry)
            ->with('success', 'Status tindak lanjut permintaan pembelian berhasil diperbarui.');
    }

    public function destroy(BuyerInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('success', 'Permintaan pembelian berhasil dihapus.');
    }
}
