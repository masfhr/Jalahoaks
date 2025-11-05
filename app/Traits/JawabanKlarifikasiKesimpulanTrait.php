<?php
namespace App\Traits;

trait JawabanKlarifikasiKesimpulanTrait {

    public function exlpodeSumberFakta($text) {
        $arrayUrl = preg_split('/\r\n|\r|\n/', $text);
        $arrayUrl = array_filter($arrayUrl);
        $arrayUrl = array_map('trim', $arrayUrl);
        $arrayUrl = str_replace(',', '', $arrayUrl);
        return $arrayUrl;
    }
}
