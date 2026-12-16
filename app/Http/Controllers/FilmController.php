<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array
    {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Antiguas (Antes de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */


    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis";
        $films = FilmController::readFilms();

        //if year and genre are null
        if (is_null($year) && is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on year or genre informed
        foreach ($films as $film) {
            if ((!is_null($year) && is_null($genre)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            } else if ((is_null($year) && !is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            } else if (!is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x categoria y año";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    public function sortFilms(){
    $title = "Listado de películas ordenadas por año (más nuevas primero)";
        $films = FilmController::readFilms();

        // descendente
        usort($films, function ($a, $b) {
            return $a['year'] < $b['year'];
        });

        return view('films.list', ["films" => $films, "title" => $title]);
}

    public function listFilmsByYear($year = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis segun el año";
        $films = FilmController::readFilms();

        if (is_null($year))
            return view('films.list', ["films" => $films, "title" => $title]);

        foreach ($films as $film) {
            if (!is_null($year) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            }
        }
        $title = "Listado de pelis filtradas por año: " . ucfirst($year);
        return view("films.list", ["films" => $films_filtered, "title" => $title]);


    }

    public function listFilmsByGenre($genre = null)
    {
        $films = FilmController::readFilms();

        if (is_null($genre)) {
            return view('films.list', [
                "films" => $films,
                "title" => "Listado de todas las pelis según el género"
            ]);
        }

        // Convierte "Ciencia-Ficción" -> "ciencia ficcion"
        $cleanGenre = str_replace('-', ' ', strtolower(Str::ascii($genre)));

        $films_filtered = array_filter($films, function ($film) use ($cleanGenre) {
            if (!isset($film['genre']))
                return false;

            $filmGenre = str_replace('-', ' ', strtolower(Str::ascii($film['genre'])));
            return $filmGenre === $cleanGenre;
        });

        return view("films.list", [
            "films" => array_values($films_filtered), // Reindexa el array
            "title" => "Listado de pelis filtradas por género: " . ucwords($cleanGenre)
        ]);
    }

    public function countFilms()
    {
        $title = "Total de películas";
        //Lee pelis
        $filmsList = FilmController::readFilms();
        //Iniciamos un for para el total
        $total = 0;
        foreach ($filmsList as $film) {
            //Vamos sumando de apoquitos
            $total++;
        }

        return view("films.count", ["films" => $total, "title" => $title]);
    }


    public function isFilm($name): bool{
    $films = FilmController::readFilms();

        foreach ($films as $film) {
            if (isset($film['name']) && strtolower(trim($film['name'])) === strtolower(trim($name))) {
                return true;
            }
        }

        return false;
    }

    public function createFilm(Request $request)
    {
        $name = $request->input('name');

        if ($this->isFilm($name)) {
            return redirect('/')->with('error', 'Error: La película "' . $name . '" ya existe.');
        }

        $films = FilmController::readFilms();

        $newFilm = [
            'name'     => $name,
            'year'     => (int) $request->input('year'),
            'genre'    => $request->input('genre'),
            'country'  => $request->input('country'),
            'duration' => (int) $request->input('duration'),
            'img_url'  => $request->input('img_url'),
        ];

        $films[] = $newFilm;

        Storage::put('/public/films.json', json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $this->listFilms();
    }
    
    }