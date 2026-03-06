<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EventCard extends Component
{
   
    public $evento;

    
    public function __construct($evento)
    {
        
        $this->evento = $evento;
    }

   
    public function render(): View|Closure|string
    {
        return view('components.event-card');
    }
}