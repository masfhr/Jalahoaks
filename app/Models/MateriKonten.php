<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MateriKonten extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'tb_materi_kontens';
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

}
