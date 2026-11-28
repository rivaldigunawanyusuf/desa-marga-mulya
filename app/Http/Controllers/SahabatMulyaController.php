<?php

namespace App\Http\Controllers;

use App\Services\SahabatMulyaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SahabatMulyaController extends Controller
{
    public function ask(Request $request, SahabatMulyaService $sahabatMulya): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:1', 'max:350'],
        ], [
            'question.required' => 'Tuliskan pertanyaan terlebih dahulu.',
            'question.min' => 'Tuliskan pertanyaan atau sapaan terlebih dahulu.',
            'question.max' => 'Pertanyaan maksimal 350 karakter.',
        ]);

        $clientKey = (string) ($request->ip() ?: 'unknown');

        // Teruskan pertanyaan mentah agar lapisan keamanan di SahabatMulyaService mendeteksi pola injeksi sebelum sanitasi HTML.
        $result = $sahabatMulya->ask($validated['question'], $clientKey);
        $statusCode = ! empty($result['disabled']) ? 503 : 200;

        return response()->json($result, $statusCode);
    }
}
