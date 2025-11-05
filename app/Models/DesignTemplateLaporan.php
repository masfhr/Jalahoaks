<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphOneOrMany;

class DesignTemplateLaporan extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'tb_design_template_laporan';
    // protected $primaryKey = 'no_laporan';
    protected $guarded = [];

    protected $casts = [
        'config' => 'object', // Casts the 'properties' column to an array
    ];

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

    public function mediaTemplate(): MorphMany {
        return $this->morphMany(
            Media::class,
            'mediaable',
            'mediaable_type',
            'mediaable_id',
            'no_laporan' // Local key di tabel 'laporan_hoaks'
        )->where('path', 'design-template-hoaks-image')->orderBy('filename', 'ASC');
    }

    /**
     * Return mediaTemplate ordered by config->urutan (array of media ids) if present.
     * Falls back to the default mediaTemplate query.
     *
     * @return \Illuminate\Support\Collection
     */
    public function mediaTemplateOrdered()
    {
        $items = $this->mediaTemplate()->get();

        // If no config or no urutan, just return items
        if (empty($this->config) || !isset($this->config->urutan) || !is_array($this->config->urutan)) {
            return $items;
        }

        $order = $this->config->urutan;

        // Map items by id for quick lookup
        $map = $items->keyBy(function ($m) {
            return (string) $m->id;
        });

        $ordered = collect();

        // First add items present in urutan in that order
        foreach ($order as $id) {
            $idStr = (string) $id;
            if ($map->has($idStr)) {
                $ordered->push($map->get($idStr));
                // remove from map so remaining items can be appended later
                $map->forget($idStr);
            }
        }

        // Append any remaining items that were not in urutan
        foreach ($map as $rem) {
            $ordered->push($rem);
        }

        return $ordered;
    }

    public function mediaStoryInstagram(): MorphOne {
        return $this->morphOne(
            Media::class,
            'mediaable',
            'mediaable_type',
            'mediaable_id',
            'no_laporan' // Local key di tabel 'laporan_hoaks'
        )->where('path', 'design-instagram-hoaks-image');
    }

    public function mediaThumbnailTwitter(): MorphOne {
        return $this->morphOne(
            Media::class,
            'mediaable',
            'mediaable_type',
            'mediaable_id',
            'no_laporan' // Local key di tabel 'laporan_hoaks'
        )->where('path', 'design-twitter-hoaks-image');
    }
}
