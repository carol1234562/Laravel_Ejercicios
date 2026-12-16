@extends('layouts.master')

@section('titulo', 'Lista de Productos')

@push('styles')
    <link rel="stylesheet" href="/css/productos.css">
@endpush

@section('contenido')

@if(empty($films))
    <FONT COLOR="red">No se ha encontrado ninguna película</FONT>
@else
        <p>Total de películas: {{ $films }}</p>
@endif

@endsection