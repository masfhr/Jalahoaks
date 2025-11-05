<?php
namespace App\Repository\DesignTemplateLaporan;
interface DesignTemplateLaporanInterface {
    public function find($no_laporan);
    public function update($no_laporan, $data);
    public function create($data);
    public function kill($no_laporan);
    public function filterByKategori($kategori);
}
