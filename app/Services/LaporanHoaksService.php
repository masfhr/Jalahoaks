<?php
namespace App\Services;

use App\Models\LaporanHoaks;
use App\Services\MinioService;
use App\Repository\Medias\MediaRepository;
use App\Repository\LaporanHoaks\LaporanHoaksRepository;
use App\Contracts\Services\LaporanHoaksServiceInterface;

class LaporanHoaksService implements LaporanHoaksServiceInterface
{
    protected $laporanHoaksRepository, $minioService, $mediaRepository;
    protected const PATH_IMAGE = 'laporan-hoaks-image';
    protected const TYPE_IMAGE = 'image/png';
    protected const MODULE = 'App\Models\LaporanHoaks';
    public function __construct(
        LaporanHoaksRepository $laporanHoaksRepository,
        MinioService $minioService,
        MediaRepository $mediaRepository
    ) {
        $this->laporanHoaksRepository = $laporanHoaksRepository;
        $this->minioService = $minioService;
        $this->mediaRepository = $mediaRepository;
    }
    /**
     * Create Laporan Hoaks
     *
     * @param array $data
     * @param mixed $files
     */
    public function createLaporan(array $data, $files = null) {

        return \DB::transaction(function () use ($data, $files) {
            // 1. Buat Laporan hoaks
            $laporanHoaks = $this->laporanHoaksRepository->create($data);

            // 2. Jika ada file unggah dan simpan ke tabel media
            if ($files) {
                $uploadFiles = $this->minioService->multiUpload(
                    'laporan_hoaks_image',
                    $files,
                    'laporan_hoaks-'.\Str::title(\Str::slug($laporanHoaks->judul_laporan))
                );

                // 3. Loop hasil upload dan simpan db ke tabel media
                $mediaToInsert = $this->loopDataMediaFile($uploadFiles, $laporanHoaks);

                // 4. create data ke table media
                if (!empty($mediaToInsert)) {
                    $this->mediaRepository->createBatch($mediaToInsert);
                }
            }

            return $laporanHoaks;
        });
    }

    /**
     * Update Laporan Hoaks
     *
     * @param array $data
     * @param mixed $files
     */
    public function updateLaporan(array $data, $files = null) {

        return \DB::transaction(function () use ($data, $files) {
            $laporanHoaks = $this->laporanHoaksRepository->update($data['no_laporan'], $data);

            if ($files) {
                $uploadFiles = $this->minioService->multiUpload(
                    'laporan_hoaks_image',
                    $files,
                    $laporanHoaks->judul_laporan
                );

                // 3. Loop hasil upload dan simpan db ke tabel media
                $mediaToInsert = $this->loopDataMediaFile($uploadFiles, $laporanHoaks);

                // 4. create data ke table media
                if (!empty($mediaToInsert)) {
                    $this->mediaRepository->createBatch($mediaToInsert);
                }
            }

            return $laporanHoaks;
        });
    }

    public function deleteLaporan($id) {
        return \DB::transaction(function () use ($id) {
            $laporan_hoak = $this->laporanHoaksRepository->find($id);
            foreach ($laporan_hoak->media as $media) {
                $this->minioService->destroy('laporan_hoaks_image', $media->filename);
            }
            $laporanHoaks = $this->laporanHoaksRepository->kill($id);
            return $laporanHoaks;
        });
    }

    private function loopDataMediaFile($data, $laporan_hoak) {
        $mediaToInsert = [];
        $now = now();

        foreach ($data['data'] as $upload) {
            $mediaToInsert[] = [
                'id' => \Str::uuid(),

                // Gunakan getMorphClass() dari objek yang baru dibuat.
                // Ini akan mengambil 'laporan_hoaks' (jika ada di MorphMap) atau 'App\Models\LaporanHoaks'.
                'mediaable_type' => $laporan_hoak->getMorphClass(),

                // Gunakan getKey() untuk mengambil nilai primary key secara dinamis.
                // Dalam kasus ini, akan mengambil nilai dari `$laporanHoaks->no_laporan`.
                'mediaable_id' => $laporan_hoak->getKey(),

                'path' => $this::PATH_IMAGE,
                'filename' => $upload['filename'],
                'module' => $this::MODULE,
                'type' => $this::TYPE_IMAGE,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        return $mediaToInsert;
    }

    /**
     * STEP DRAFT JAWABAN KLARIFIKASI
     */

    /**
     * Update To Hoaks After Input Jawban Klarifikasi
     * @param mixed $data
     * @return array
     */
    public function updateToHoaks($no_laporan, $data) {
        return \DB::transaction(function () use ($data, $no_laporan) {
            $laporan_hoak = $this->laporanHoaksRepository->find($no_laporan);

            $word = explode('-', $laporan_hoak->url);
            $first_word = strtolower($word[0]);
            $url = $first_word == 'hoaks' ? $laporan_hoak->url : ucfirst(\Str::slug('Hoaks-'.$laporan_hoak['url']));

            $laporan_hoak->hasil_klarifikasi = $data['hasil_klarifikasi'];
            $laporan_hoak->sub_hasil_klarifikasi = $data['sub_hasil_klarifikasi'];
            $laporan_hoak->url = $url;
            $laporan_hoak->judul_laporan = str_starts_with($laporan_hoak->judul_laporan, '[Hoaks] - ') ? $laporan_hoak->judul_laporan : '[Hoaks] - ' . $laporan_hoak->judul_laporan;
            $laporan_hoak->save();
            return $laporan_hoak;
        });
    }

    /**
     * Update To Fakta After Input Jawban Klarifikasi
     * @param mixed $data
     * @return array
     */
    public function updateToFakta($no_laporan, $data) {
        return \DB::transaction(function () use ($data, $no_laporan) {
            $laporan_hoak = $this->laporanHoaksRepository->find($no_laporan);
            $laporan_hoak->hasil_klarifikasi = $data['hasil_klarifikasi'];
            $laporan_hoak->sub_hasil_klarifikasi = 'not-defined';
            $laporan_hoak->url = ucfirst(\Str::slug(str_starts_with($laporan_hoak->judul_laporan, '[Fakta] - ') ? $laporan_hoak->judul_laporan : '[Fakta] - ' . $laporan_hoak->judul_laporan));
            $laporan_hoak->judul_laporan = str_starts_with($laporan_hoak->judul_laporan, '[Fakta] - ') ? $laporan_hoak->judul_laporan : '[Fakta] - ' . $laporan_hoak->judul_laporan;
            $laporan_hoak->save();
            return $laporan_hoak;
        });
    }

    /**
     * Update To Klarifikasi After Input Jawban Klarifikasi
     * @param mixed $data
     * @return array
     */
    public function updateToKlarifikasi($no_laporan, $data) {
        return \DB::transaction(function () use ($no_laporan, $data) {
            $laporan_hoak = $this->laporanHoaksRepository->find($no_laporan);
            $laporan_hoak->hasil_klarifikasi = $data['hasil_klarifikasi'];
            $laporan_hoak->sub_hasil_klarifikasi = 'not-defined';
            $laporan_hoak->url = ucfirst(\Str::slug(str_starts_with($laporan_hoak->judul_laporan, '[Klarifikasi] - ') ? $laporan_hoak->judul_laporan : '[Klarifikasi] - ' . $laporan_hoak->judul_laporan));
            $laporan_hoak->judul_laporan = str_starts_with($laporan_hoak->judul_laporan, '[Klarifikasi] - ') ? $laporan_hoak->judul_laporan : '[Klarifikasi] - ' . $laporan_hoak->judul_laporan;
            $laporan_hoak->save();
            return $laporan_hoak;
        });
    }

    /**
     * Update To Opini After Input Jawban Klarifikasi
     * @param mixed $data
     * @return array
     */
    public function updateToOpini($no_laporan, $data) {
        return \DB::transaction(function () use ($no_laporan, $data) {
            $laporan_hoak = $this->laporanHoaksRepository->find($no_laporan);
            $laporan_hoak->hasil_klarifikasi = $data['hasil_klarifikasi'];
            $laporan_hoak->sub_hasil_klarifikasi = $data['sub_hasil_klarifikasi'];
            $laporan_hoak->url = ucfirst(\Str::slug('Opini-'.$data['url']));
            $laporan_hoak->judul_laporan = '[Opini] - '.$data['judul_laporan'];
            $laporan_hoak->save();
            return $laporan_hoak;
        });
    }
}
