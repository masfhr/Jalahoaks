<?php
namespace App\Repository\Literasi;
interface LiterasiInterface {
    public function lists();
    public function find($id);
    public function update($id, $data);
    public function create($data);
    public function kill($id);
}
