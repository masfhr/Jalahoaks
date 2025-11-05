<?php
namespace App\Repository\LaporanHoaks;

interface LaporanHoaksInterface {
    public function find(int $no_laporan);
    public function update(int $no_laporan, array $data);
    public function create(array $data);
    public function kill(int $no_laporan);
    public function findByWhateverUWant(array $params);
    public function setPublish(int $no_laporan);
    public function setPrivate(int $no_laporan);
}
