<?php
namespace App\Contracts\Services;
interface VerificationServiceInterface {
    public function init($action, $data);
    public function lists();
    public function approveVerification($user_id, $laporan_id, $type);
    public function declineVerification($user_id, $laporan_id, $type);
    public function submitNApprove($user_id, $data);
    public function submitOnly($user_id, $data);
    public function approvePublish($id_laporan);
}
