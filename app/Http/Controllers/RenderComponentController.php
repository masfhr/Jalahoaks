<?php

namespace App\Http\Controllers;

use App\Models\LaporanHoaks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;

class RenderComponentController extends Controller
{
    public function __invoke(Request $request) {
        $component = $request->component;
        switch ($component) {
            case 'modal-laporan':
                $return = $this->modal_laporan($request);
                break;

            default:
                # code...
                break;
        }
        return $return;
    }

    private function modal_laporan(Request $request) {
        $no_laporan = $request->no_laporan;

        $laporan_hoak = LaporanHoaks::find($no_laporan);
        $laporan_hoak->load(['JawabanKlarifikasi', 'MateriKonten', 'Verification', 'media']);
        $data = $laporan_hoak;
        return view('components.modal-laporan', compact('data'))->render();
    }
}
