<?php
namespace App\Contracts\Services;

interface KesimpulanServiceInterface {
    public function find($no_laporan);
    public function update($no_laporan, $data);
    public function create($data);
    public function kill($no_laporan);
    public function findalreadyInputPenjelasan($no_laporan);
}
