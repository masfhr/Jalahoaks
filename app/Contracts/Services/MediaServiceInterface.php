<?php
namespace App\Contracts\Services;
interface MediaServiceInterface {
    public function upload($path, $files, $filename);
    public function multiUpload($path, $files, $filename);
    public function destroy($path, $filename);
    public function view($path, $filename);
}
