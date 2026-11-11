<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\MovieSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/dashboard', function () {
    return view('controlpanel.dashboard');
})->name('movies.index');

Route::get('/movies/search', MovieSearchController::class)->name('movies.search');
Route::get('/movies/favorites', [MovieController::class, 'favorites'])->name('movies.favorites');
Route::post('/movies/{imdbID}/favorite', [MovieController::class, 'addFavorite'])
    ->where('imdbID', 'tt\d{7,10}')
    ->name('movies.favorites.store');
Route::delete('/movies/{imdbID}/favorite', [MovieController::class, 'removeFavorite'])
    ->where('imdbID', 'tt\d{7,10}')
    ->name('movies.favorites.destroy');
Route::get('/movies/{imdbID}', [MovieController::class, 'show'])
    ->where('imdbID', 'tt\d{7,10}')
    ->name('movies.show');

Route::get('/My', fn () => redirect()->route('movies.favorites'));
