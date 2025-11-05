<?php
namespace App\Repository\MateriKonten;

interface MateriKontenInterface {
    public function find($no_laporan);
    public function update($no_laporan, $data);
    public function create($data);
    public function kill($no_laporan);
}
