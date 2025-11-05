<?php
namespace App\Repository\Medias;

use App\Models\Media;
use App\Repository\Medias\MediaInterface;

class MediaRepository implements MediaInterface {

    protected const MEDIA_CONFIG = [
        'laporan-hoaks' => [
            'path' => 'laporan-hoaks-image',
            'type' => 'image/png',
            'module' => 'App\Models\LaporanHoaks',
        ],
        'klarifikasi-hoaks' => [
            'path' => 'klarifikasi-hoaks-image',
            'type' => 'image/png',
            'module' => 'App\Models\JawabanKlarifikasi',
        ]
    ];

    /**
     * Find Media by No Laporan and Path
     * @param mixed $no_laporan
     * @param mixed $path
     * @return array|object
     */
    public function find($no_laporan, $path) {
        return Media::where('mediaable_id', $no_laporan)->where('path', $path)->get();
    }
    public function update($no_laporan, $type, $params) {

    }
    public function create($data){
        return Media::create($data);
    }
    public function kill($no_laporan, $type){

    }

    public function killByFilename($filename) {
        return Media::where('filename', $filename)->delete();
    }

    public function createBatch($data) {
        return Media::insert($data);
    }

    /**
     * Loop Hasil upload dan simpan data ke tabel media
     * @param mixed $data (Berisi File yang sudah diupload)
     * @param mixed $module
     * @param mixed $type (Berisi path dari media yang akan disimpan)
     * @return void
     */
    public function loopDataMediaFile($data, $module, $type) {
        $mediaToInsert = [];
        $now = now();

        foreach ($data['data'] as $upload) {
            $mediaToInsert[] = [
                'id' => \Str::uuid(),

                // Gunakan getMorphClass() dari objek yang baru dibuat.
                // Ini akan mengambil 'Model' (jika ada di MorphMap) atau 'App\Models\LaporanHoaks'.
                'mediaable_type' => $module->getMorphClass(),

                // Gunakan getKey() untuk mengambil nilai primary key secara dinamis.
                // Dalam kasus ini, akan mengambil nilai dari `$laporanHoaks->no_laporan`.
                'mediaable_id' => $module->no_laporan,

                'path' => $this::MEDIA_CONFIG[$type]['path'],
                'filename' => $upload['filename'],
                'module' => $this::MEDIA_CONFIG[$type]['module'],
                'type' => $this::MEDIA_CONFIG[$type]['type'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($mediaToInsert)) {
            $this->createBatch($mediaToInsert);
        }

    }
}
