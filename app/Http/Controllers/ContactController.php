<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\VillageProfile;
use App\Support\TextHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $profile = VillageProfile::firstOrFail();

        return view('public.contact', [
            'profile' => $profile,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot field: ignore automated bot submissions silently while returning neutral feedback.
        if ($request->filled('website_url')) {
            return redirect()
                ->route('kontak.index')
                ->with('success', 'Terima kasih. Pesan Anda telah diterima oleh sistem.');
        }

        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_contact' => [
                'required',
                'string',
                'max:120',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $raw = trim((string) $value);
                    $isEmail = filter_var($raw, FILTER_VALIDATE_EMAIL) !== false;
                    $isWa = TextHelper::isValidIndonesianWhatsapp($raw);
                    if (! $isEmail && ! $isWa) {
                        $fail('Masukkan nomor WhatsApp Indonesia yang valid (misal 081234567890) atau alamat email aktif.');
                    }
                },
            ],
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'sender_name.required' => 'Nama lengkap wajib diisi.',
            'sender_contact.required' => 'Nomor WhatsApp atau alamat email wajib diisi agar staf dapat menghubungi kembali.',
            'subject.required' => 'Topik atau keperluan pesan wajib diisi.',
            'body.required' => 'Isi pesan atau pertanyaan wajib diisi.',
            'body.min' => 'Isi pesan minimal 10 karakter agar maksud pertanyaan jelas.',
            'body.max' => 'Isi pesan maksimal 3.000 karakter.',
        ]);

        $msg = Message::create([
            'sender_name' => $validated['sender_name'],
            'sender_contact' => $validated['sender_contact'],
            'subject' => $validated['subject'],
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        $ticketNumber = sprintf('#ASP-%s-%04d', now('Asia/Jakarta')->format('Ym'), $msg->id);

        return redirect()
            ->route('kontak.index')
            ->with('contact_ticket', $ticketNumber)
            ->with('success', "Pesan Anda terkirim dengan nomor tiket {$ticketNumber}. Staf Kantor Desa Marga Mulya akan membacanya dan membalas pada jam kerja Senin s.d. Jumat (sekitar 1 s.d. 2 hari kerja).");
    }
}
