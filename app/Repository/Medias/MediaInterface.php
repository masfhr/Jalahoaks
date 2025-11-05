<?php
namespace App\Repository\Medias;
interface MediaInterface {
    public function find($no_laporan, $type);
    public function update($no_laporan, $type, $params);
    public function create($params);
    public function kill($no_laporan, $type);
    public function killByFilename($filename);
    public function createBatch($params);
    public function loopDataMediaFile($data, $laporan_hoak, $type);

}
