<?php

namespace App\View\Components\Choice1;

use App\Models\LaporanHoaks;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SliderTopTwo extends Component
{
    protected $laporan_hoaks;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->laporan_hoaks = LaporanHoaks::has('DesignTemplate')->where('step_laporan', 'finish')->where('status_laporan', 'PUBLISH')->limit(2)->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('homepage.choice-1.widget.SliderTopTwo', ['laporan_hoaks' => $this->laporan_hoaks]);
    }

    // private function temporary() {
    //     return [

    //     ];
    // }
}
