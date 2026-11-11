<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MovieSearchTest extends TestCase
{
    public function test_it_searches_omdb_and_returns_movie_results(): void
    {
        config(['services.omdb.api_key' => 'test-key']);
        Http::fake([
            'www.omdbapi.com/*' => Http::response([
                'Response' => 'True',
                'totalResults' => '1',
                'Search' => [[
                    'Title' => 'Batman',
                    'Year' => '2022',
                    'imdbID' => 'tt1877830',
                    'Type' => 'movie',
                    'Poster' => 'https://example.com/poster.jpg',
                ]],
            ]),
        ]);

        $this->getJson('/movies/search?q=Batman&page=2')
            ->assertOk()
            ->assertJsonPath('totalResults', 1)
            ->assertJsonPath('movies.0.Title', 'Batman');

        Http::assertSent(function ($request) {
            parse_str(parse_url($request->url(), PHP_URL_QUERY) ?? '', $query);

            return parse_url($request->url(), PHP_URL_HOST) === 'www.omdbapi.com'
                && ($query['apikey'] ?? null) === 'test-key'
                && ($query['s'] ?? null) === 'Batman'
                && ($query['page'] ?? null) === '2';
        });
    }

    public function test_it_reports_when_the_omdb_api_key_is_missing(): void
    {
        config(['services.omdb.api_key' => null]);

        $this->getJson('/movies/search?q=Batman')
            ->assertServiceUnavailable()
            ->assertJsonPath('message', 'API key OMDb belum diatur. Tambahkan OMDB_API_KEY ke file .env.');

        Http::assertNothingSent();
    }

    public function test_it_validates_the_search_query(): void
    {
        config(['services.omdb.api_key' => 'test-key']);

        $this->getJson('/movies/search?q=a')
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Masukkan kata kunci minimal 2 karakter.');

        Http::assertNothingSent();
    }

    public function test_it_returns_an_empty_result_when_no_movies_match(): void
    {
        config(['services.omdb.api_key' => 'test-key']);
        Http::fake([
            'www.omdbapi.com/*' => Http::response([
                'Response' => 'False',
                'Error' => 'Movie not found!',
            ]),
        ]);

        $this->getJson('/movies/search?q=NoSuchMovie')
            ->assertOk()
            ->assertJsonPath('movies', [])
            ->assertJsonPath('totalResults', 0);
    }
}
