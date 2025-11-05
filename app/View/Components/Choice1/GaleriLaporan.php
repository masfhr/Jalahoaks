<?php

namespace App\View\Components\Choice1;

use Closure;
use App\Models\LaporanHoaks;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class GaleriLaporan extends Component {
    public $laporan_hoaks, $laporanDikelompokkan;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $data = LaporanHoaks::where('hasil_klarifikasi', 'HOAKS')->where('step_laporan', 'finish')->where('status_laporan', 'PUBLISH')->get();
        $this->laporan_hoaks = $data->take(5);
        $this->laporanDikelompokkan = $data->groupBy('sub_hasil_klarifikasi');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('homepage.choice-1.widget.GaleriLaporan');
    }

}

