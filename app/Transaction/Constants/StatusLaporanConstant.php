<?php

namespace App\Transaction\Constants;

/**
 *
 */

final class StatusLaporanConstant {
    public const STATUS_LAPORAN = [
        'DRAFT',
        'DIKIRIM_EDITOR',
        'DIKIRIM_STAFF',
        'DIKIRIM_KASI',
        'DIKIRIM_DESIGNER',
        'SELESAI_DESIGN',
        'DITERIMA_KASI_AKHIR',
        'PUBLISH',
    ];

    public const STATUS_LAPORAN_LABEL = [
        'DRAFT' => 'Draft',
        'DIKIRIM_EDITOR' => 'Dikirim ke Editor',
        'DIKIRIM_STAFF' => 'Dikirim ke Staff',
        'DIKIRIM_KASI' => 'Dikirim ke Kasi',
        'DIKIRIM_DESIGNER' => 'Dikirim ke Designer',
        'SELESAI_DESIGN' => 'Selesai Design',
        'DITERIMA_KASI_AKHIR' => 'Diterima Kasi Akhir',
        'PUBLISH' => 'Publish',
    ];

    public const BADGE_STATUS_LAPORAN = [
        'DRAFT' => 'secondary',
        'DIKIRIM_EDITOR' => 'primary',
        'DIKIRIM_STAFF' => 'primary',
        'DIKIRIM_KASI' => 'primary',
        'DIKIRIM_DESIGNER' => 'primary',
        'SELESAI_DESIGN' => 'primary',
        'DITERIMA_KASI_AKHIR' => 'primary',
        'PUBLISH' => 'success',
    ];
}
?>
