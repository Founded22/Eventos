<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocalEventController extends Controller
{
    public function index()
    {
        $eventos = [
            ['nombre' => 'Noche de Jazz Acústico', 'fecha' => 'Viernes', 'imagen' => 'images/locales/jazz.png'],
            ['nombre' => 'Tributo a Zoé', 'fecha' => 'Sábado', 'imagen' => 'images/locales/tributo-zoe.jpg'],
        ];
        return view('secciones.locales', compact('eventos'));
    }
}
