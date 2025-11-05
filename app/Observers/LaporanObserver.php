<?php

namespace App\Observers;

use App\Events\LaporanNotificationEvent;
use App\Models\LaporanHoaks;
use App\Models\LogsLaporan;
use App\Models\Notifications;
use App\Services\NotificationService;
use App\Transaction\Constants\GlobalConstant;
use Notification;

class LaporanObserver
{
    protected $notificationService;
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the LaporanHoaks "created" event.
     */
    public function created(LaporanHoaks $laporanHoaks): void
    {
        LogsLaporan::create([
            'no_laporan' => $laporanHoaks->no_laporan,
            'step_laporan' => $laporanHoaks->step_laporan,
            'status_laporan' => $laporanHoaks->status_laporan,
            'last_process' => $laporanHoaks->pic,
            'message' => 'Created'
        ]);

        // $this->notificationService->newLaporan($laporanHoaks->no_laporan, $laporanHoaks->pic);
    }

    /**
     * Handle the LaporanHoaks "updated" event.
     */
    public function updated(LaporanHoaks $laporanHoaks): void
    {
        LogsLaporan::create([
            'no_laporan' => $laporanHoaks->no_laporan,
            'step_laporan' => $laporanHoaks->step_laporan,
            'status_laporan' => $laporanHoaks->status_laporan,
            'last_process' => $laporanHoaks->pic,
            'message' => 'Updated'
        ]);

        // $this->notificationService->nextStep($laporanHoaks->no_laporan, $laporanHoaks->pic, $laporanHoaks->step_laporan);
    }

    /**
     * Handle the LaporanHoaks "deleted" event.
     */
    public function deleted(LaporanHoaks $laporanHoaks): void
    {
        LogsLaporan::create([
            'no_laporan' => $laporanHoaks->no_laporan,
            'step_laporan' => $laporanHoaks->step_laporan,
            'status_laporan' => $laporanHoaks->status_laporan,
            'last_process' => $laporanHoaks->pic,
            'message' => 'Deleted'
        ]);

        LogsLaporan::whereNoLaporan($laporanHoaks->no_laporan)->delete();
        Notifications::whereJsonContains('data', [
            'no_laporan' => $laporanHoaks->no_laporan
        ])->delete();
    }

    /**
     * Handle the LaporanHoaks "restored" event.
     */
    public function restored(LaporanHoaks $laporanHoaks): void
    {
        //
    }

    /**
     * Handle the LaporanHoaks "force deleted" event.
     */
    public function forceDeleted(LaporanHoaks $laporanHoaks): void
    {
        //
    }
}
