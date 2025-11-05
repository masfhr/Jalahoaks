<?php
namespace App\Services;
use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;
use App\Contracts\Services\MinioServiceInterface;

class MinioService implements MinioServiceInterface {
    protected $client, $end_point, $path;
    public function __construct() {
        $client = new S3Client([
            'version' => 'latest',
            'region' => 'us-east-2',
            'endpoint' => env('MINIO_ENDPOINT'),
            'use_path_style_endpoint' => true,
            'credentials' => [
                'key'    => env('MINIO_KEY'),
                'secret' => env('MINIO_SECRET')
            ],
            'http' => [
                'verify' => false
            ],
        ]);
        $this->client = $client;
        $this->end_point = 'https://s3-ip.epjlp-yanip.net/jalahoaks-stage/';
        $this->path = [
            'laporan_hoaks_image' => 'Laravel/laporan-hoaks-image',
            'klarifikasi_hoaks_image' => 'Laravel/klarifikasi-hoaks-image',
            'design_template_hoaks_image' => 'Laravel/design-template-hoaks-image',
            'design_instagram_hoaks_image' => 'Laravel/design-instagram-hoaks-image',
            'design_twitter_hoaks_image' => 'Laravel/design-twitter-hoaks-image',

            // 'mr_document' => 'monthly_report_document',
            // 'mr_thumbnail' => 'monthly_report_thumbnail',
            // 'lv_thumbnail' => 'literasi_video_thumbnail',
            // 'komik_bang_jala' => 'komik_bang_jala',
            // 'friday_chill' => 'friday_chill',
            // 'nyata' => 'nyata'
        ];
    }

    /**
     * Proses Upload
     *
     * @param mixed $path
     * @param mixed $file
     * @param mixed $filename
     * @return array{filename: mixed, status: bool, url: string|array{message: string, status: bool}}
     */
    public function upload($path, $file, $filename) {
        $filePath = $file;
        try {
            $this->client->putObject([
                'Bucket' => env('MINIO_BUCKET'),
                'Key' => $this->path[$path].'/'.$filename,
                'SourceFile' => $filePath,
                'CacheControl' => 'no-cache, no-store, must-revalidate',
                'ContentDisposition' => 'inline',
                'ACL' => 'public-read'
            ]);
            return ['status' => true, 'filename' => $filename, 'url' => $this->end_point . $this->path[$path].'/'.$filename];
        } catch (S3Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Proses Multiple Upload
     *
     * @param mixed $path
     * @param mixed $files
     * @param mixed $judul_laporan
     * @return array{data: array, status: bool}
     */
    public function multiUpload($path, $files, $judul_laporan) {
        $responses = [];
        for ($i = 0; $i < count($files); $i++) {
            $ext_video = $files[$i]->getClientOriginalExtension();
            $filename = $judul_laporan . '-' . $i . '.' . $ext_video;
            $responses[] = $this->upload(
                $path,
                $files[$i]->getPathname(),
                $filename
            );
        }
        return ['status' => true, 'data' => $responses];
    }

    public function destroy($path, $filename) {
        try {
            $this->client->deleteObject([
                'Bucket' => env('MINIO_BUCKET'),
                'Key' => $this->path[$path].'/'.$filename,
            ]);
            return ['status' => true, 'message' => 'Berhasil Hapus Gambar'];
        } catch (\Throwable $th) {
            return ['status' => false, 'message' => $th->getMessage()];
        }
    }

    public function view($path, $filename) {
        return $this->end_point . $this->path[$path].'/'.$filename;
    }

    public function download($path, $filename) {

    }

    public function load_css($path, $filename) {

    }
}
