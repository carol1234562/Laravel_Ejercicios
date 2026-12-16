<?php

use App\Http\Controllers\FilmController;
use App\Http\Middleware\ValidateYear;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
//creamos un nuevo bloque ya que ahora mismo el que tenemos nos lista las peliculas y 
//ahora queremos añadir. 
Route ::middleware('url') -> group(function(){
    route::group(['prefix' => 'filmin'], function(){
        route::post('film', [FilmController::class, "createFilm"])->name('film');
    });
});

Route::middleware('year')->group(function() {
    Route::group(['prefix'=>'filmout'], function(){
        // Routes included with prefix "filmout"
        Route::get('oldFilms/{year?}',[FilmController::class, "listOldFilms"])->name('oldFilms');
        Route::get('newFilms/{year?}',[FilmController::class, "listNewFilms"])->name('newFilms');
        Route::get('films/{year?}/{genre?}',[FilmController::class, "listFilms"])->name('listFilms');
        Route::get('listFilmsByYear/{year?}', [FilmController::class, "listFilmsByYear"])-> name('yearFilms');
        Route::get('listFilmsByGenre/{genre?}', [FilmController::class, "listFilmsByGenre"])-> name('GenreFilms');
        Route::get('countFilms', [FilmController::class, 'countFilms'])->name('countFilms');
        Route::get('sortFilms', [FilmController::class, 'sortFilms'])->name('sortFilms');

        });
});


