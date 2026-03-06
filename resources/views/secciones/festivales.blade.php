@extends('layouts.festivales-layout')

@section('titulo', 'Festivales de Música')
@section('cabecera', 'Temporada de Festivales 2026')

@section('contenido')
    <h2>Próximos Festivales</h2>
    
    {{-- Uso de directiva @if para verificar si hay eventos --}}
    @if(count($eventos) > 0)
        <div class="grid">
            {{-- Uso de directiva @foreach para iterar los datos --}}
            @foreach($eventos as $evento)
                {{-- Uso del componente reutilizable pasando la variable --}}
                <x-event-card :evento="$evento" />
            @endforeach
        </div>
    @else
        <p>Por el momento no hay festivales programados.</p>
    @endif
@endsection