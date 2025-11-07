<?php
namespace App\Repository\Literasi;

use App\Models\Literasi;

class LiterasiRepository implements LiterasiInterface
{
    public function lists(){
        return Literasi::all();
    }
    public function find($id) {
        return Literasi::find($id);
    }
    public function update($id, $data) {

    }
    public function create($data) {

    }
    public function kill($id) {

    }
}

