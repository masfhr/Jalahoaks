<?php
namespace App\Contracts\Services;
interface MinioServiceInterface {
    public function upload($path, $files, $filename);
    public function multiUpload($path, $files, $filename);
    public function destroy($path, $filename);
    public function view($path, $filename);
    public function download($path, $filename);
}
