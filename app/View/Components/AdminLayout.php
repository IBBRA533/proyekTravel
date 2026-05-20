<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AdminLayout extends Component
{
    public function render(): View
    {
        // Mengarahkan ke blade admin
    return view('components.admin-layout');
    }
}