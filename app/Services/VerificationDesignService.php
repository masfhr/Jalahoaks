<?php
namespace App\Services;

use App\Contracts\Services\VerificationDesignServiceInterface;
use App\Models\LaporanHoaks;

class VerificationDesignService implements VerificationDesignServiceInterface {
    public function listsMix() {
        $data = LaporanHoaks::verifikasiAkhirKasie()->orderBy('no_laporan', 'asc')->get();
        return $data;
    }

    public function lists() {
        $data = LaporanHoaks::verifikasiDesign()->orderBy('no_laporan', 'asc')->get();
        return $data;
    }
    public function approveVerification($user_id, $laporan_id, $type) {

    }
    public function declineVerification($user_id, $laporan_id, $type) {

    }
}
