<?php

namespace App\View\Components\Choice1;

use Closure;
use App\Models\LaporanHoaks;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class Youtube extends Component {

    /**
     * Create a new component instance.
     */
    public function __construct()
    {

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('homepage.choice-1.widget.Youtube');
    }

}

