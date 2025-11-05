<?php
namespace App\Services;
use App\Repository\Medias\MediaRepository;
use App\Contracts\Services\KesimpulanServiceInterface;
use App\Models\JawabanKlarifikasi;
use App\Repository\LaporanHoaks\LaporanHoaksRepository;
use App\Repository\JawabanKlarifikasi\JawabanKlarifikasiRepository;

class KesimpulanService implements KesimpulanServiceInterface
{
    protected $jawabanKlarifikasi, $laporanHoaksRepository, $minioService, $mediaRepository;
    public function __construct(
        MediaRepository $mediaRepository,
        MinioService $minioService,
        LaporanHoaksRepository $laporanHoaksRepository,
        JawabanKlarifikasiRepository $jawabanKlarifikasi
    ) {
        $this->jawabanKlarifikasi = $jawabanKlarifikasi;
        $this->laporanHoaksRepository = $laporanHoaksRepository;
        $this->minioService = $minioService;
        $this->mediaRepository = $mediaRepository;
    }
    public function find($no_laporan) {
        return $this->jawabanKlarifikasi->find($no_laporan);
    }
    public function update($no_laporan, $data) {
        return \DB::transaction(function () use ($no_laporan, $data) {

            // 1. Cari Laporan Hoaks
            $laporan_hoak = $this->laporanHoaksRepository->find($no_laporan);
            $laporan_hoak->load('JawabanKlarifikasi');
            $module = $laporan_hoak->JawabanKlarifikasi;

            // 2. Jika ada file unggah dan simpan ke tabel media
            if (!empty($data['file'])) {

                $uploadFiles = $this->minioService->multiUpload(
                    'klarifikasi_hoaks_image',
                    $data['file'],
                    'pencarian_fakta-'.$laporan_hoak->judul_laporan
                );

                // 3. Loop hasil upload dan simpan db ke tabel media
                $this->mediaRepository->loopDataMediaFile($uploadFiles, $module, 'klarifikasi-hoaks');
            }


            $this->jawabanKlarifikasi->update($no_laporan, [
                'penjelasan' => $data['penjelasan'],
                'kesimpulan' => $data['kesimpulan'],
                'link_jawaban' => $data['link_jawaban'],
                'hasil_klarifikasi' => $data['hasil_klarifikasi'],
                'sub_hasil_klarifikasi' => $data['sub_hasil_klarifikasi'] ?? 'not-defined',
                'updated_at' => now()
            ]);

            return $laporan_hoak;
        });
    }
    public function create($data) {

    }
    public function kill($no_laporan) {

    }

    public function findalreadyInputPenjelasan($no_laporan) {

    }

}

