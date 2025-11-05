<?php
namespace App\Repository\JawabanKlarifikasi;

use App\Models\JawabanKlarifikasi;

class JawabanKlarifikasiRepository implements JawabanKlarifikasiInterface {
    public function find($no_laporan) {

    }
    public function update($no_laporan, $data) {
        $JawabanKlarifikasi = JawabanKlarifikasi::whereNoLaporan($no_laporan)->first();
        $JawabanKlarifikasi->LaporanHoak->hasil_klarifikasi = $data['hasil_klarifikasi'] ?? $JawabanKlarifikasi->LaporanHoak->hasil_klarifikasi;
        $JawabanKlarifikasi->LaporanHoak->sub_hasil_klarifikasi = $data['sub_hasil_klarifikasi'] ?? $JawabanKlarifikasi->LaporanHoak->sub_hasil_klarifikasi;
        $JawabanKlarifikasi->LaporanHoak->save();
        $JawabanKlarifikasi->penjelasan = $data['penjelasan'];
        $JawabanKlarifikasi->kesimpulan = isset($data['kesimpulan']) ? $data['kesimpulan']: null;
        $JawabanKlarifikasi->link_jawaban = isset($data['link_jawaban']) ? json_encode($data['link_jawaban']) : null;
        $JawabanKlarifikasi->save();
        return $JawabanKlarifikasi;
    }
    public function create($data) {
        return JawabanKlarifikasi::create($data);
    }
    public function kill($no_laporan) {

    }

    /**
     * STEP 2
     * Cek already Input Penjelasan
     * @param mixed $no_laporan
     * @return boolean
     */
    public function alreadyInputPenjelasan($no_laporan)  {
        return JawabanKlarifikasi::whereNoLaporan($no_laporan)->whereNotNull('penjelasan')->exists();
    }

}
