<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

// GANTI BAGIAN INI: Dari AdminLayout menjadi AppLayout
class AppLayout extends Component 
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        // Biasanya untuk penumpang atau layout umum
        return view('layouts.app'); 
    }
}