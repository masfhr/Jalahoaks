<?php
namespace App\Contracts\Services;
interface LaporanHoaksServiceInterface {
    public function createLaporan(array $data, $files = null);
    public function updateLaporan(array $data, $files = null);
    public function deleteLaporan($id);
    public function updateToHoaks($no_laporan, array $data);
    public function updateToFakta($no_laporan, array $data);
    public function updateToKlarifikasi($no_laporan, array $data);
    public function updateToOpini($no_laporan, array $data);
}

