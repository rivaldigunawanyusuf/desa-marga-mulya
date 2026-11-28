<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CitizenQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CitizenQuestionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $questions = CitizenQuestion::query()
            ->when($status && array_key_exists($status, CitizenQuestion::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.questions.index', [
            'questions' => $questions,
            'statuses' => CitizenQuestion::STATUSES,
            'activeStatus' => $status,
        ]);
    }

    public function updateStatus(Request $request, CitizenQuestion $question): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:terjawab,belum_terjawab,dijadikan_konten'],
        ]);

        $question->update($validated);

        return back()->with('success', 'Status pertanyaan warga Sahabat Mulya diperbarui.');
    }

    public function destroy(CitizenQuestion $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'Catatan pertanyaan warga dihapus.');
    }
}
