<?php
namespace App\Services;

use App\Models\LaporanHoaks;
use App\Repository\Medias\MediaRepository;
use App\Transaction\Constants\StepLaporanConstant;
use App\Repository\Verifikasi\VerifikasiRepository;
use App\Contracts\Services\StepLaporanServiceInterface;
use App\Repository\MateriKonten\MateriKontenRepository;
use App\Repository\DesignTemplateLaporan\DesignTemplateLaporanRepository;
use App\Repository\JawabanKlarifikasi\JawabanKlarifikasiRepository;

class StepLaporanService implements StepLaporanServiceInterface {
    protected   $stepLaporanConstant,
                $jawabanKlarifikasiRepository,
                $mediaRepository,
                $materiKontenRepository,
                $verifikasiRepository,
                $designTemplateLaporanRepository;
    public function __construct(
        StepLaporanConstant $stepLaporanConstant,
        JawabanKlarifikasiRepository $jawabanKlarifikasiRepository,
        MediaRepository $mediaRepository,
        MateriKontenRepository $materiKontenRepository,
        VerifikasiRepository $verifikasiRepository,
        DesignTemplateLaporanRepository $designTemplateLaporanRepository
    ) {
        $this->stepLaporanConstant = $stepLaporanConstant;
        $this->jawabanKlarifikasiRepository = $jawabanKlarifikasiRepository;
        $this->mediaRepository = $mediaRepository;
        $this->materiKontenRepository = $materiKontenRepository;
        $this->verifikasiRepository = $verifikasiRepository;
        $this->designTemplateLaporanRepository = $designTemplateLaporanRepository;
    }

    /**
     * Summary of nextStep
     * @param mixed $no_laporan
     * @return array{status: mixed, step: mixed}
     */
    public function nextStep($no_laporan) {
        $laporan_hoaks = LaporanHoaks::find($no_laporan);
        $status__current_key = array_keys($this->stepLaporanConstant::STEP_LAPORAN, $laporan_hoaks->step_laporan)[0];
        /**  if ($laporan_hoaks->step_laporan == 'input-draft-materi') {
        *     $laporan_hoaks->status_laporan = 'DIKIRIM_EDITOR';
        *     $message = 'Laporan Berhasil Dikirim ke Editor!';
        * }
        */

        $next_step = $status__current_key + 1;
        $status__current = $this->stepLaporanConstant::STEP_LAPORAN[$next_step];

        // Mengajukan dan baru dibuatkan Draft Jawaban Klarifikasi.
        // Dan Penjelasan, Kesimpulan dan Link Jawaban belum diisi.
        if ($status__current == 'input-pencarian-fakta') {
            if ($this->mediaRepository->find($no_laporan, 'laporan-hoaks-image')->isEmpty()) {
                $message = 'Belum ada Gambar Hoaks, masukan terlebih dahulu!';
                return ['status'=> false, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
            }
            $this->jawabanKlarifikasiRepository->create([
                'no_laporan' => $laporan_hoaks->no_laporan,
            ]);
            $message = 'Berhasil, Melanjutkan Ke Tahap Pencarian Fakta!';
        }


        // Mengajukan tetapi belum input kesimpulan
        if ($status__current == 'input-jawaban-laporan' &&
            !$this->jawabanKlarifikasiRepository->alreadyInputPenjelasan($laporan_hoaks->no_laporan)) {
            $message = 'Belum Ada Kesimpulan, Silahkan Isi Terlebih Dahulu Sebelum Melanjutkan ke Tahap Selanjutnya!';
            return ['status'=> false, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
        } else {
            $message = 'Berhasil, Melanjutkan ke Tahap Input Jawaban Laporan';
        }

        if ($status__current == 'input-draft-materi') {
            $this->materiKontenRepository->create([
                'no_laporan' => $laporan_hoaks->no_laporan,
            ]);
            $message = 'Berhasil, Melanjutkan ke Tahap Input Materi Konten';
        }

        if ($status__current == 'input-design-template') {
            if ($laporan_hoaks->status_laporan == 'DRAFT') {
                $this->verifikasiRepository->create([
                    'no_laporan' => $laporan_hoaks->no_laporan,
                ]);
                $status__current == 'input-draft-materi';
                $message = 'Berhasil, Mengajukan Verifikasi ke Editor!';
                $laporan_hoaks->status_laporan = 'DIKIRIM_EDITOR';
                $laporan_hoaks->save();
                return ['status' => true, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
            }

            if ($laporan_hoaks->status_laporan == 'DIKIRIM_EDITOR') {
                $message = 'Berhasil, Mengajukan Verifikasi ke Staff!';
                $laporan_hoaks->status_laporan = 'DIKIRIM_STAFF';
                $laporan_hoaks->save();
                return ['status' => true, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
            }

            if ($laporan_hoaks->status_laporan == 'DIKIRIM_STAFF') {
                $message = 'Berhasil, Mengajukan Verifikasi ke Kasie!';
                $laporan_hoaks->status_laporan = 'DIKIRIM_KASI';
                $laporan_hoaks->save();
                return ['status' => true, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
            }

            if ($laporan_hoaks->status_laporan == 'DIKIRIM_KASI') {
                $message = 'Berhasil, Laporan akan disiapkan Design Template!';
                $laporan_hoaks->status_laporan = 'DIKIRIM_DESIGNER';
                $laporan_hoaks->step_laporan = 'input-design-template';
                $laporan_hoaks->save();

                if (empty($this->designTemplateLaporanRepository->find($laporan_hoaks->no_laporan))) {
                    $this->designTemplateLaporanRepository->create([
                        'no_laporan' => $laporan_hoaks->no_laporan,
                        'config' => [
                            'caption_instagram' => null,
                            'thumbnail' => null,
                            'story_instagram' => null
                        ]
                    ]);
                }

                return ['status' => true, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
            }


        }

        if ($status__current == 'finish') {
            if ($laporan_hoaks->status_laporan == 'SELESAI_DESIGN') {
                $message = 'Berhasil, Design akan dikirim ke Kasie!';
                $laporan_hoaks->status_laporan = 'DITERIMA_KASI_AKHIR';
                $laporan_hoaks->step_laporan = 'input-design-template';
                $laporan_hoaks->save();

                return ['status' => true, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];

            }
        }


        // Melanjutkan ke tahap Pengisian Kesimpulan dan Link Sumber Fakta
        // if($status__current == 'input-jawaban-laporan' &&
        //     $this->jawabanKlarifikasiRepository->alreadyInputPenjelasan($laporan_hoaks->no_laporan)) {
        //     $message = 'Berhasil, Melanjutkan ke Tahap Pengisian Kesimpulan dan Link Sumber Fakta';
        // }else{
        //     $message = 'Belum ada '
        //     return ['status' => false, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
        // }

        $laporan_hoaks->step_laporan = $status__current;
        $laporan_hoaks->save();
        return ['status'=> true, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan, 'message' => $message];
    }

    /**
     * Summary of previousStep
     * @param mixed $no_laporan
     * @return array
     */
    public function previousStep($no_laporan) {
        $laporan_hoaks = LaporanHoaks::find($no_laporan);
        $status__current_key = array_keys($this->stepLaporanConstant::STEP_LAPORAN, $laporan_hoaks->step_laporan)[0];
        if ($laporan_hoaks->step_laporan == 'input-laporan') {
            return ['status' => false];
        } else {
            $previous_step = $status__current_key - 1;
        }
        $status__current = $this->stepLaporanConstant::STEP_LAPORAN[$previous_step];
        $laporan_hoaks->step_laporan = $status__current;

        if ($status__current == 'input-laporan') {
            $laporan_hoaks->hasil_klarifikasi = 'not-defined';
            $laporan_hoaks->sub_hasil_klarifikasi = 'not-defined';
            $laporan_hoaks->tematik = 'not-defined';
            $laporan_hoaks->status_laporan = 'DRAFT';
            $laporan_hoaks->url = ucfirst(\Str::slug($laporan_hoaks->judul_laporan));
            $laporan_hoaks->save();
            if (!empty($laporan_hoaks->load('JawabanKlarifikasi'))) {
                $laporan_hoaks->JawabanKlarifikasi->delete();
            }

            if (!empty($laporan_hoaks->load('media'))) {
                $laporan_hoaks->JawabanKlarifikasi->delete();
            }
        }

        $laporan_hoaks->save();
        return ['status' => true, 'step' => $status__current, 'status_laporan' => $laporan_hoaks->status_laporan];
    }

    public function goToStep($no_laporan, $destination_step) {

    }
}
