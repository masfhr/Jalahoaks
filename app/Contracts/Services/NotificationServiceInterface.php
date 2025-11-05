<?php
namespace App\Contracts\Services;
interface NotificationServiceInterface {
    public function newLaporan($no_laporan, $created_by);
    public function nextStep($no_laporan, $created_by, $step);
    public function submitToEditor($no_laporan, $created_by);

}
