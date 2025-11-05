<?php
namespace App\Services;

use App\Models\User;
use App\Contracts\Services\NotificationServiceInterface;
use App\Notifications\LaporanHoaksNotification;

class NotificationService implements NotificationServiceInterface {
    public function newLaporan($no_laporan, $created_by) {
        $users = User::role(['admin', 'fact-check', 'editor', 'staff', 'kasie'])->get();
        foreach ($users as $user) {
            $user->notify(new LaporanHoaksNotification(
                \Auth::user()->id,
                $user->id,
                'someone add new Laporan',
                $no_laporan,
                route('admin.laporan-hoaks.index'),
                'input-laporan'
            ));
        }
    }
    public function nextStep($no_laporan, $created_by, $step) {
        switch ($step) {
            case 'input-pencarian-fakta':
                $this->pencarianFakta($no_laporan, $created_by, $step);
                break;

            default:
                # code...
                break;
        }
    }
    public function submitToEditor($no_laporan, $created_by) {

    }

    private function pencarianFakta($no_laporan, $created_by, $step) {
        $users = User::role(['admin', 'fact-check', 'editor'])->get();
        foreach ($users as $user) {
            $user->notify(new LaporanHoaksNotification(
                \Auth::user()->id,
                $user->id,
                'Laporan is being fact-checked',
                $no_laporan,
                route('admin.laporan-hoaks.index'),
                $step
            ));
        }
    }
}
