<?php
namespace App\Contracts\Services;
interface StepLaporanServiceInterface {
    public function nextStep($no_laporan);
    public function previousStep($no_laporan);
    public function goToStep($no_laporan, $destination_step);
}
