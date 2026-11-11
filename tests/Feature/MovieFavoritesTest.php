<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MovieFavoritesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['services.omdb.api_key' => 'test-key']);
    }

    public function test_it_shows_movie_details_inside_the_application(): void
    {
        Http::fake([
            'www.omdbapi.com/*' => Http::response($this->movieDetails()),
        ]);

        $this->get('/movies/tt0372784')
            ->assertOk()
            ->assertSee('Batman Begins')
            ->assertSee('Bruce Wayne')
            ->assertSee('Tambah ke favorit')
            ->assertDontSee('www.imdb.com');
    }

    public function test_a_movie_can_be_added_and_removed_from_session_favorites(): void
    {
        Http::fake([
            'www.omdbapi.com/*' => Http::response($this->movieDetails()),
        ]);

        $this->post('/movies/tt0372784/favorite')
            ->assertRedirect('/movies/tt0372784');

        $this->get('/movies/favorites')
            ->assertOk()
            ->assertSee('Batman Begins')
            ->assertSee('Hapus');

        $this->get('/movies/tt0372784')
            ->assertOk()
            ->assertSee('Hapus dari favorit');

        $this->delete('/movies/tt0372784/favorite')
            ->assertRedirect('/movies/favorites');

        $this->get('/movies/favorites')
            ->assertOk()
            ->assertSee('Belum ada film favorit');
    }

    public function test_it_rejects_invalid_imdb_ids(): void
    {
        $this->get('/movies/not-an-imdb-id')
            ->assertNotFound();

        Http::assertNothingSent();
    }

    private function movieDetails(): array
    {
        return [
            'Response' => 'True',
            'Title' => 'Batman Begins',
            'Year' => '2005',
            'Rated' => 'PG-13',
            'Released' => '15 Jun 2005',
            'Runtime' => '140 min',
            'Genre' => 'Action, Adventure',
            'Director' => 'Christopher Nolan',
            'Writer' => 'Bob Kane',
            'Actors' => 'Christian Bale, Michael Caine',
            'Plot' => 'Bruce Wayne becomes Batman.',
            'Language' => 'English',
            'Country' => 'United States',
            'Awards' => 'Nominated for 1 Oscar.',
            'Poster' => 'https://example.com/poster.jpg',
            'Ratings' => [['Source' => 'Internet Movie Database', 'Value' => '8.2/10']],
            'imdbRating' => '8.2',
            'imdbID' => 'tt0372784',
            'BoxOffice' => '$206,863,479',
            'Type' => 'movie',
        ];
    }
}
