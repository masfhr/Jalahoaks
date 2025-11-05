<?php
namespace App\Repository\Verifikasi;

use App\Models\Verifications;
use App\Repository\Verifikasi\VerifikasiInterface;

class VerifikasiRepository implements VerifikasiInterface
{
    protected $verifikasi;
    public function __construct(Verifications $verifications) {
        $this->verifikasi = $verifications;
    }
    public function find($no_laporan) {
        return $this->verifikasi->whereNoLaporan($no_laporan)->first();
    }
    public function update($no_laporan, $verification_step) {

    }
    public function create($data) {
        $this->verifikasi->create($data);
    }
    public function kill($no_laporan) {

    }

    public function alreadyVerif($no_laporan, $verification_step) {
        return $this->verifikasi->whereNoLaporan($no_laporan)->whereVerificationStep($verification_step)->exists();
    }
}
