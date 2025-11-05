<?php
namespace App\Traits;
use App\Models\LaporanHoaks;
use App\Traits\JawabanKlarifikasiKesimpulanTrait;

trait LaporanHoaksTrait {
    use JawabanKlarifikasiKesimpulanTrait;

    public function generateIDLaporan() {
        return LaporanHoaks::orderBy('no_laporan', 'DESC')->first()->no_laporan + 1;
    }

    public function explodePartModule($request) {
        $action = $request->action;

        // 1. Ubah setiap item menjadi format "key=value" yang sudah di-encode.
        $queryStringParts = array_map(function($item) {
            return urlencode($item['name']) . '=' . urlencode($item['value']);
        }, $request->formData);


        // 2. Gabungkan semuanya menjadi satu query string.
        $queryString = implode('&', $queryStringParts);

        // Hasilnya akan seperti: "laporan_hoak%5Bhasil_klarifikasi%5D=HOAKS&..."

        // 3. Gunakan parse_str untuk mengubah string menjadi array bersarang.
        parse_str($queryString, $result);
        $result['jawaban_klarifikasi']['link_jawaban'] = $this->exlpodeSumberFakta($result['tags']);
        return $result;
    }


}
