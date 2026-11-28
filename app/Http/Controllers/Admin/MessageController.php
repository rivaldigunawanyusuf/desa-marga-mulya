<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $messages = Message::query()
            ->when($status === 'belum_dibaca', fn ($q) => $q->where('is_read', false))
            ->when($status === 'sudah_dibaca', fn ($q) => $q->where('is_read', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'activeStatus' => $status,
            'unreadCount' => Message::unread()->count(),
        ]);
    }

    public function show(Message $message): View
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function toggleRead(Message $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);

        $statusText = $message->is_read ? 'ditandai sudah dibaca' : 'ditandai belum dibaca';

        return back()->with('success', "Pesan dari {$message->sender_name} {$statusText}.");
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Pesan warga berhasil dihapus.');
    }
}
