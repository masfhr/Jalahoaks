<?php
namespace App\Repository\Verifikasi;
interface VerifikasiInterface {
    public function find($no_laporan);
    public function update($no_laporan, $verification_step);
    public function create($data);
    public function kill($no_laporan);
    public function alreadyVerif($no_laporan, $verification_step);

}
