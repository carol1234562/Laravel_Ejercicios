@extends('layouts.master')

@section('titulo', 'Lista de Productos')

@push('styles')
    <link rel="stylesheet" href="/css/productos.css">
@endpush

@section('contenido')

@if(empty($films))
    <FONT COLOR="red">No hay ninguna pelicula</FONT>
@else
    <div align="center">
    <table border="1">
        <tr>
            @foreach($films as $film)
                @foreach(array_keys($film) as $key)
                    <th>{{$key}}</th>
                @endforeach
                @break
            @endforeach
        </tr>

        @foreach($films as $film)
            <tr>
                <td>{{$film['name']}}</td>
                <td>{{$film['year']}}</td>
                <td>{{$film['genre']}}</td>
                <td>{{$film['duration']}}</td>
                <td>{{$film['country']}}</td>
                <td><img src={{$film['img_url']}} style="width: 100px; heigth: 120px;" /></td>
            </tr>
        @endforeach
    </table>
</div>
@endif

@endsection