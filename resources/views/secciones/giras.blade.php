@extends('layouts.giras-layout')

@section('titulo', 'Giras Internacionales')
@section('cabecera', 'Giras y Tours 2026')

@section('contenido')
    <h2>Próximas Giras</h2>
    
  
    @if(count($eventos) > 0)
        <div class="grid">
         
            @foreach($eventos as $evento)
              
                <x-event-card :evento="$evento" />
            @endforeach
        </div>
    @else
        <p>Por el momento no hay giras programadas.</p>
    @endif
@endsection