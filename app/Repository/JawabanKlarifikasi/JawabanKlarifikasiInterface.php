<?php
namespace App\Repository\JawabanKlarifikasi;
interface JawabanKlarifikasiInterface {
    public function find($no_laporan);
    public function update($no_laporan, $data);
    public function create($data);
    public function kill($no_laporan);
    public function alreadyInputPenjelasan($no_laporan);

}
