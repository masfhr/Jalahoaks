<?php
namespace App\Contracts\Services;

interface VerificationDesignServiceInterface {
    public function listsMix();
    public function lists();
    public function approveVerification($user_id, $laporan_id, $type);
    public function declineVerification($user_id, $laporan_id, $type);

}
