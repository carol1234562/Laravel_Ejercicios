@extends('layouts.master')

@section('titulo', 'Lista de Productos')

@push('styles')
    <link rel="stylesheet" href="/css/productos.css">
@endpush

@section('contenido')

    <h4 class="mt-4">Lista de Peliculas</h4>
        <hr>

    <ul>
        <li><a href=/filmout/oldFilms>Pelis antiguas</a></li>
        <li><a href=/filmout/newFilms>Pelis nuevas</a></li>
        <li><a href=/filmout/films>Pelis</a></li>
        <li><a href=/filmout/listFilmsByYear>Pelis segun año</a></li>
        <li><a href=/filmout/listFilmsByGenre>Pelis segun genero</a></li>
        <li><a href=/filmout/countFilms>Total de pelis</a></li>
        <li><a href=/filmout/sortFilms>Pelis al reves</a></li>
    </ul>

        <hr>

    <h4>Añadir peli</h4>

    {{-- Muestra el mensaje de error si la URL es inválida o la película ya existe --}}
    @if(session('error'))
        <div style="color: red; font-weight: bold; margin-bottom: 10px;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('film') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nombre:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <br>

        <div>
            <label for="year">Año:</label>
            <input type="number" id="year" name="year" required>
        </div>
        <br>

        <div>
            <label for="genre">Genero:</label>
            <input type="text" id="genre" name="genre" required>
        </div>
        <br>

        <div>
            <label for="country">Pais:</label>
            <input type="text" id="country" name="country" required>
        </div>
        <br>

        <div>
            <label for="duration">Duracion:</label>
            <input type="number" id="duration" name="duration" required>
        </div>
        <br>

        <div>
            <label for="img_url">IMG URL:</label>
            <input type="text" id="img_url" name="img_url" required>
        </div>
        <br>

        <button type="submit">submit</button>
    </form>

    </ul>
    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Include any additional HTML or Blade directives here -->

@endsection