<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FestivalController extends Controller
{
    public function index()
    {
        $eventos = [
            ['nombre' => 'Corona Capital', 'fecha' => '15 de Noviembre', 'imagen' => 'images/festivales/corona-capital.jpeg'],
            ['nombre' => 'Vive Latino', 'fecha' => '18 de Marzo', 'imagen' => 'images/festivales/vive-latino.jpg'],
        ];
        return view('secciones.festivales', compact('eventos'));
    }
}