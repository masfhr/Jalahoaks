<?php
namespace App\Services;

use App\Services\LaporanHoaksService;
use App\Contracts\Services\JawabanKlarifikasiServiceInterface;
use App\Repository\JawabanKlarifikasi\JawabanKlarifikasiRepository;

class JawabanKlarifikasiService implements JawabanKlarifikasiServiceInterface {

    protected $laporanHoaksService, $jawabanKlarifikasiRepository;
    public function __construct(
        LaporanHoaksService $laporanHoaksService,
        JawabanKlarifikasiRepository $jawabanKlarifikasiRepository
    ) {
        $this->laporanHoaksService = $laporanHoaksService;
        $this->jawabanKlarifikasiRepository = $jawabanKlarifikasiRepository;
    }

    public function createJawabanKlarifikasi(array $data, $files = null) {

    }
    public function updateJawabanKlarifikasi($no_laporan, array $data) {
        $return = [];
        switch ($data['hasil_klarifikasi']) {
            case 'FAKTA':
                $return = $this->laporanHoaksService->updateToFakta($no_laporan, $data);
                break;

            case 'KLARIFIKASI':
                $return = $this->laporanHoaksService->updateToKlarifikasi($no_laporan, $data);
                break;

            case 'OPINI':
                $return = $this->laporanHoaksService->updateToOpini($no_laporan, $data);
                break;

            default:
                $return = $this->laporanHoaksService->updateToHoaks($no_laporan, $data);
                break;
        }

        $this->jawabanKlarifikasiRepository->update($return['no_laporan'], $data);
        return ['status' => true, 'data' => $return];
    }

    public function deleteJawabanKlarifikasi($id) {

    }

}
