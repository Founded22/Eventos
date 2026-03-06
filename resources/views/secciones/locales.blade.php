@extends('layouts.giras-layout')

@section('titulo', 'Giras Internacionales')
@section('cabecera', 'Giras y Tours 2026')

@section('contenido')
    <h2>Próximas Giras</h2>
    
    {{-- Uso de directiva @if para verificar si hay eventos --}}
    @if(count($eventos) > 0)
        <div class="grid">
            {{-- Uso de directiva @foreach para iterar los datos del TourController --}}
            @foreach($eventos as $evento)
                {{-- Reutilizamos exactamente el mismo componente --}}
                <x-event-card :evento="$evento" />
            @endforeach
        </div>
    @else
        <p>Por el momento no hay giras programadas.</p>
    @endif
@endsection