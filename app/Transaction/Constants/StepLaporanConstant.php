<?php

namespace App\Transaction\Constants;

/**
 *
 */

final class StepLaporanConstant {
    public const STEP_LAPORAN = [
        'input-laporan',
        'input-pencarian-fakta',
        'input-jawaban-laporan',
        'input-draft-materi',
        'input-design-template',
        'finish'
    ];
    public const ICON_STATUS_LAPORAN = [
        'input-laporan' => 'fas fa-edit',
        'input-pencarian-fakta' => 'fas fa-edit',
        'input-jawaban-laporan' => 'fas fa-edit',
        'input-draft-materi' => 'fas fa-edit',
        'input-design-template' => 'fas fa-images',
        'finish' => 'fas fa-check-square'
    ];
    public const STEP_LAPORAN_LABEL = [
        'input-laporan' => 'Input Laporan',
        'input-pencarian-fakta' => 'Input Penjelasan',
        'input-jawaban-laporan' => 'Input Kesimpulan, dan Link Jawaban',
        'input-draft-materi' => 'Input Draft Materi',
        'input-design-template' => 'Input Design Template',
        'finish' => 'Finish'
    ];
}
?>
