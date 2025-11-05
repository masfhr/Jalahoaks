<?php
namespace App\Repository\DesignTemplateLaporan;

use App\Models\DesignTemplateLaporan;
use App\Models\LaporanHoaks;
use App\Repository\DesignTemplateLaporan\DesignTemplateLaporanInterface;

class DesignTemplateLaporanRepository implements DesignTemplateLaporanInterface {
    public function find($no_laporan) {
        return DesignTemplateLaporan::whereNoLaporan($no_laporan)->first();
    }
    public function update($no_laporan, $data) {

    }
    public function create($data) {
        DesignTemplateLaporan::create($data);
    }
    public function kill($no_laporan) {

    }
    public function filterByKategori($kategori) {
        $laporan_hoak = LaporanHoaks::whereHasilKlarifikasi(strtoupper($kategori))
            ->whereStepLaporan('input-design-template')
            ->whereIn('status_laporan', ['DIKIRIM_DESIGNER', 'SELESAI_DESIGN'])
            ->get();
        $laporan_hoak->load(['DesignTemplate']);
        return $laporan_hoak;
    }
    function updateConfig($no_laporan, $data) {
        $design_template = $this->find($no_laporan);
        $config = $design_template->config;
        $config->custom_instagram = $data[0]['filename'];
        $design_template->config = $config;
        $design_template->save();
    }
}
