<?php

namespace App\View\Components\Choice1;

use App\Models\LaporanHoaks;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SliderNews extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $laporan_hoaks = LaporanHoaks::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('homepage.choice-1.widget.SliderNews');
    }
}
