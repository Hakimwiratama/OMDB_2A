<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MovieController extends Controller
{
    public function show(string $imdbID)
    {
        $movie = $this->fetchMovie($imdbID);

        if ($movie instanceof \Illuminate\Http\RedirectResponse) {
            return $movie;
        }

        abort_if($movie === null, 404, 'Film tidak ditemukan.');

        return view('controlpanel.movie', [
            'movie' => $movie,
            'isFavorite' => request()->session()->has("favorites.$imdbID"),
        ]);
    }

    public function favorites(Request $request)
    {
        return view('controlpanel.My', [
            'favorites' => $request->session()->get('favorites', []),
        ]);
    }

    public function addFavorite(Request $request, string $imdbID)
    {
        $movie = $this->fetchMovie($imdbID);

        if ($movie instanceof \Illuminate\Http\RedirectResponse) {
            return $movie;
        }

        abort_if($movie === null, 404, 'Film tidak ditemukan.');

        $request->session()->put("favorites.$imdbID", $movie);

        return redirect()->route('movies.show', $imdbID)
            ->with('success', 'Film ditambahkan ke favorit.');
    }

    public function removeFavorite(Request $request, string $imdbID)
    {
        $request->session()->forget("favorites.$imdbID");

        return redirect()->route('movies.favorites')
            ->with('success', 'Film dihapus dari favorit.');
    }

    private function fetchMovie(string $imdbID): array|RedirectResponse|null
    {
        $apiKey = config('services.omdb.api_key');

        if (! $apiKey) {
            return redirect()->route('movies.index')
                ->with('error', 'API key OMDb belum diatur. Tambahkan OMDB_API_KEY ke file .env.');
        }

        try {
            $response = Http::acceptJson()
                ->withOptions([
                    'verify' => config('services.omdb.ca_bundle') ?: true,
                ])
                ->timeout(10)
                ->get('https://www.omdbapi.com/', [
                    'apikey' => $apiKey,
                    'i' => $imdbID,
                    'plot' => 'full',
                ]);
        } catch (ConnectionException) {
            return redirect()->route('movies.index')
                ->with('error', 'Tidak dapat terhubung ke OMDb. Coba lagi beberapa saat lagi.');
        }

        if (! $response->successful()) {
            return redirect()->route('movies.index')
                ->with('error', 'Layanan OMDb sedang bermasalah. Coba lagi beberapa saat lagi.');
        }

        $movie = $response->json();

        if (! is_array($movie) || ($movie['Response'] ?? null) !== 'True') {
            if (isset($movie['Error']) && str_contains($movie['Error'], 'Invalid API key')) {
                return redirect()->route('movies.index')
                    ->with('error', 'API key OMDb tidak valid. Periksa nilai OMDB_API_KEY di file .env.');
            }

            return null;
        }

        return $movie;
    }
}
