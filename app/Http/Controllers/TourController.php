<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        $eventos = [
            ['nombre' => 'Debi Tirar Mas Fotos - Bad Bunny', 'fecha' => '21 de Diciembre', 'imagen' => 'images/giras/bad-bunny-tour.jpg'],
            ['nombre' => 'Artic Monkeys', 'fecha' => '7 de Octubre', 'imagen' => 'images/giras/artic-monkey.jpg'],
            ['nombre' => 'After Hours til Dawn - The Weeknd', 'fecha' => '9 de Septiembre', 'imagen' => 'images/giras/the-weeknd.jpg'],
        ];
        return view('secciones.giras', compact('eventos'));
    }
}