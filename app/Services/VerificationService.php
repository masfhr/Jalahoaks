<?php
namespace App\Services;

use App\Models\LaporanHoaks;
use Illuminate\Support\Collection;
use App\Repository\Verifikasi\VerifikasiRepository;
use App\Repository\LaporanHoaks\LaporanHoaksRepository;
use App\Contracts\Services\VerificationServiceInterface;
use App\Repository\JawabanKlarifikasi\JawabanKlarifikasiRepository;
use App\Repository\MateriKonten\MateriKontenRepository;

class VerificationService implements VerificationServiceInterface {
    protected
        $verificationsRepository,
        $laporanHoaksRepository,
        $jawabanKlarifikasiRepository,
        $materiKontenRepository,
        $stepLaporanService,
        $verif;
    public function __construct(
        VerifikasiRepository $verificationsRepository,
        LaporanHoaksRepository $laporanHoaksRepository,
        JawabanKlarifikasiRepository $jawabanKlarifikasiRepository,
        MateriKontenRepository $materiKontenRepository,
        StepLaporanService $stepLaporanService
    ) {
        $this->verificationsRepository = $verificationsRepository;
        $this->laporanHoaksRepository = $laporanHoaksRepository;
        $this->jawabanKlarifikasiRepository = $jawabanKlarifikasiRepository;
        $this->materiKontenRepository = $materiKontenRepository;
        $this->stepLaporanService = $stepLaporanService;
        $this->verif = [];
    }

    public function init($type, $data) {

        switch (true) {
            case \Auth::user()->can('verifikasi-editor'):
                $this->verif = ['verified_editor' => now()];
                $message = 'Berhasil Verifikasi Editor';
                break;
            case \Auth::user()->can('verifikasi-staff'):
                $this->verif = ['verified_staff' => now()];
                $message = 'Berhasil Verifikasi Staff';
                break;
            case \Auth::user()->can('verifikasi-kasie'):
                $this->verif = ['verified_kasie' => now()];
                $message = 'Berhasil Verifikasi Kasie';
                break;
            case \Auth::user()->can('verifikasi-kasie-design'):
                $this->verif = ['verified_kasie_design' => now()];
                $message = 'Berhasil Verifikasi Kasie Design';
                break;

            default:
                return ['status' => false, 'Anda Tidak Memiliki Hak Akses'];
        }

        if ($type == 'change') {
            $this->submitOnly(\Auth::user()->id, $data);
            $message = 'Berhasil Simpan Data, Tanpa Verifikasi!';
        }else{
            $this->submitNApprove(\Auth::user()->id, $data);
        }
        return ['status' => true, 'message' => $message];
    }

    public function submitNApprove($user_id, $data) {
        $this->jawabanKlarifikasiRepository->update($data['laporan_hoak']['no_laporan'], $data['jawaban_klarifikasi']);
        $this->materiKontenRepository->update($data['laporan_hoak']['no_laporan'], $data['materi_konten']);
        $this->stepLaporanService->nextStep($data['laporan_hoak']['no_laporan']);
        $this->verificationsRepository->update($data['laporan_hoak']['no_laporan'], $this->verif);
        return true;
    }

    public function submitOnly($user_id, $data) {
        return \DB::transaction(function () use ($user_id, $data) {
            $this->jawabanKlarifikasiRepository->update($data['laporan_hoak']['no_laporan'], $data['jawaban_klarifikasi']);
            $this->materiKontenRepository->update($data['laporan_hoak']['no_laporan'], $data['materi_konten']);
        });
    }

    public function lists() {
        $data = LaporanHoaks::get();
        if (\Auth::user()->hasRole('editor')) {
            $data = LaporanHoaks::submitEditor()->orderBy('no_laporan', 'asc')->get();
        }

        if (\Auth::user()->hasRole('staff')) {
            $data = LaporanHoaks::submitStaff()->orderBy('no_laporan', 'asc')->get();
        }

        if (\Auth::user()->hasRole('kasie')) {
            $data = LaporanHoaks::submitKasie()->orderBy('no_laporan', 'asc')->get();
        }
        $data->load('Verification');
        return $data;
    }

    public function approveVerification($user_id, $laporan_id, $type){

    }

    public function declineVerification($user_id, $laporan_id, $type){

    }

    public function approvePublish($id_laporan) {

        return \DB::transaction(function () use ($id_laporan) {
            // dd(LaporanHoaks::where('id'))
            $laporan_hoak = LaporanHoaks::whereId($id_laporan)->firstOrFail();
            $laporan_hoak->status_laporan = 'PUBLISH';
            $laporan_hoak->step_laporan = 'finish';
            $laporan_hoak->save();
            return $laporan_hoak;
        });
    }

}
