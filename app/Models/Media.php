<?php

namespace App\Models;

use App\Services\MinioService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'tb_media';
    public $incrementing = false; // Disable auto-incrementing
    protected $guarded = [];
    protected $appends = ['view_image'];

    /**
     * Mendefinisikan relasi polymorphic balik.
     * Media ini bisa dimiliki oleh LaporanHoaks, Artikel, atau model lainnya.
     */
    public function mediaable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getViewImageAttribute() {
        $minioService = new MinioService();
        return $minioService->view(\Str::slug($this->path, '_'), $this->filename);
    }

}
