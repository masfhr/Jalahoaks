<?php
namespace App\Transaction\Constants;

final class GlobalConstant {
    public const VERIFICATION_FROM_TO = [
        '3' => '5',
        '5' => '5',

        '4' => '6'
    ];

    public const SUB_HASIL_KLARIFIKASI = [
        'FABRICATED-CONTENT'    => 'Konten Buatan (Fabricated Content)',
        'MANIPULATED-CONTENT'   => 'Konten Manipulasi (Manipulated Content)',
        'IMPOSTER-CONTENT'      => 'Konten Tiruan / Tipuan (Impostor Content)',
        'FALSE-CONTEXT'         => 'Konteks yang Salah (False Context)',
        'MISLEADING-CONTENT'    => 'Konten/Informasi Sesat (Misleadidng Content)',
        'FALSE-CONNECTION'      => 'Informasi Tidak Berhubungan (False Connection)',
        'SATIRE-PARODI'         => 'Sindiran/Parodi (Satire or Parodi)',
    ];

}
