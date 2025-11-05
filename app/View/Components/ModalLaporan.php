<?php
namespace App\View\Components;

use App\Models\LaporanHoaks;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ModalLaporan extends Component {
    /**
     * Create a new component Modal Laporan
     */
    public function __construct() {
        $data = LaporanHoaks::first();
        $data->load(['JawabanKlarifikasi', 'MateriKonten', 'Verification', 'media']);
        view()->share('data', $data);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.modal-laporan');
    }
}
