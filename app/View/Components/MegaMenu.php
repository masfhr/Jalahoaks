<?php

namespace App\View\Components;

use Illuminate\View\View;
use App\Models\LaporanHoaks;
use Illuminate\View\Component;

class MegaMenu extends Component
{
    public $all_laporans, $all_laporan_hoaks, $all_laporan_faktas, $all_klarifikasis;
    public function __construct() {
        $this->all_laporans = LaporanHoaks::published()->orderBy('tgl_laporan', 'DESC')->limit(4)->get();
        $this->all_laporan_hoaks = LaporanHoaks::HoaksPublished()->orderBy('tgl_laporan', 'DESC')->limit(4)->get();
        $this->all_laporan_faktas = LaporanHoaks::FaktasPublished()->orderBy('tgl_laporan', 'DESC')->limit(4)->get();
        $this->all_klarifikasis = LaporanHoaks::KlarifikasisPublished()->orderBy('tgl_laporan', 'DESC')->limit(4)->get();
    }
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('homepage.choice-1.layouts.mega-menu');
    }
}
