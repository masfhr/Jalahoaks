<?php
namespace App\Services;

use App\Contracts\Services\MediaServiceInterface;
use App\Repository\Medias\MediaRepository;

class MediaService implements MediaServiceInterface
{
    protected $minioService, $mediaRepository;
    public function __construct(
        MinioService $minioService,
        MediaRepository $mediaRepository
    ) {
        $this->minioService = $minioService;
        $this->mediaRepository = $mediaRepository;
    }
    public function upload($path, $files, $filename) {

    }
    public function multiUpload($path, $files, $filename) {

    }
    public function destroy($path, $filename) {
        $delete = $this->minioService->destroy($path, $filename);
        if ($delete) {
            $media_delete = $this->mediaRepository->killByFilename($filename);
            if ($media_delete) {
                return ['status' => true, 'message' => 'Berhasil Hapus Gambar'];
            }
        } return ['status' => false, 'message' => 'Gagal Hapus Gambar'];
    }
    public function view($path, $filename) {

    }
}
