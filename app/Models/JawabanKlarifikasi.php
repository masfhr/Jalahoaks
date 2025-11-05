<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JawabanKlarifikasi extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'tb_draft_jawaban_klarifikasis';
    protected $guarded = [];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'no_laporan';
    }

    /**
     * Get the LaporanHoak associated with the JawabanKlarifikasi
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function LaporanHoak(): BelongsTo
    {
        return $this->belongsTo(LaporanHoaks::class, 'no_laporan');
    }

    // Relation
    public function media(): MorphMany {
        // Pastikan semua parameter ini sudah benar, terutama yang terakhir (local key)
        return $this->morphMany(
            Media::class,
            'mediaable',
            'mediaable_type',
            'mediaable_id',
            'no_laporan' // Local key di tabel 'laporan_hoaks'
        );
    }
}
