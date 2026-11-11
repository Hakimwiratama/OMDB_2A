<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class MovieSearchController extends Controller
{
    public function __invoke(Request $request)
    {
        try {
            $validated = $request->validate([
                'q' => ['required', 'string', 'min:2', 'max:100'],
                'page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Masukkan kata kunci minimal 2 karakter.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $apiKey = config('services.omdb.api_key');

        if (! $apiKey) {
            return response()->json([
                'message' => 'API key OMDb belum diatur. Tambahkan OMDB_API_KEY ke file .env.',
            ], 503);
        }

        try {
            $response = Http::acceptJson()
                ->withOptions([
                    'verify' => config('services.omdb.ca_bundle') ?: true,
                ])
                ->timeout(10)
                ->get('https://www.omdbapi.com/', [
                    'apikey' => $apiKey,
                    's' => $validated['q'],
                    'page' => $validated['page'] ?? 1,
                ]);
        } catch (ConnectionException) {
            return response()->json([
                'message' => 'Tidak dapat terhubung ke OMDb. Coba lagi beberapa saat lagi.',
            ], 502);
        }

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Layanan OMDb sedang bermasalah. Coba lagi beberapa saat lagi.',
            ], 502);
        }

        $data = $response->json();

        if (! is_array($data) || ! isset($data['Response'])) {
            return response()->json([
                'message' => 'OMDb mengembalikan respons yang tidak valid.',
            ], 502);
        }

        if ($data['Response'] !== 'True') {
            $message = $data['Error'] ?? 'Film tidak ditemukan.';

            if (str_contains($message, 'Invalid API key')) {
                return response()->json([
                    'message' => 'API key OMDb tidak valid. Periksa nilai OMDB_API_KEY di file .env.',
                ], 503);
            }

            return response()->json([
                'movies' => [],
                'totalResults' => 0,
                'message' => $message,
            ]);
        }

        return response()->json([
            'movies' => $data['Search'] ?? [],
            'totalResults' => (int) ($data['totalResults'] ?? 0),
            'message' => null,
        ]);
    }
}
