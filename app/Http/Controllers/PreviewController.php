<?php

namespace App\Http\Controllers;

use App\Models\LaporanHoaks;
use Illuminate\Http\Request;

class PreviewController extends Controller
{
    public function __invoke($url, $id) {

        $laporan_hoak = LaporanHoaks::whereId($id)->whereUrl($url)->first();

        if ($laporan_hoak->step_laporan == 'finish' && $laporan_hoak->status_laporan == 'PUBLISH') {
            abort(404, 'Whoops.. Halaman Tidak Ditemukan!');
        }

        if (!$laporan_hoak) {
            abort(404, 'Laporan tidak ditemukan');
        }
        return view('homepage.preview-choice-2', compact('laporan_hoak'));
    }
}
