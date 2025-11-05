<?php
namespace App\Contracts\Services;
interface JawabanKlarifikasiServiceInterface {
    public function createJawabanKlarifikasi(array $data, $files = null);
    public function updateJawabanKlarifikasi($no_laporan, array $data);
    public function deleteJawabanKlarifikasi($id);

}
