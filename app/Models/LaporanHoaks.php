<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Traits\HasMorphCascade;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanHoaks extends Model
{
    use HasFactory, HasUuids, HasMorphCascade;
    protected $table = 'tb_laporan_hoaks';
    protected $primaryKey = 'no_laporan';
    protected $morphCascade = ['media'];
    protected $guarded = [];
    protected $appends = [
        'date_humans',
        'diff_for_humans',
        'judul_ellipsis',
        'isi_laporan_ellipsis',
        'media_design_template',
        'media_story_instagram',
        'media_thumbnail_twitter',
    ];


    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'id';
    }

    public function scopeActive($query) {
        $query->where('is_active', "ACTIVE");
    }

    public function scopeInActive(Builder $query) {
        $query->where('is_active', "INACTIVE");
    }

    public function scopeStatus(Builder $query, $params) {
        $query->where('status_laporan', $params);
    }

    public function scopeStep(Builder $query, $params){
        $query->where('step_laporan', $params);
    }

    public function scopePublished($query) {
        $query->where('status_laporan', 'PUBLISH')->where('is_active', 'ACTIVE')->where('step_laporan', 'finish');
    }
    public function scopeHoaksPublished($query) {
        $query->where('status_laporan', 'PUBLISH')->where('is_active', 'ACTIVE')->where('step_laporan', 'finish')->where('hasil_klarifikasi', 'HOAKS');
    }
    public function scopeFaktasPublished($query) {
        $query->where('status_laporan', 'PUBLISH')->where('is_active', 'ACTIVE')->where('step_laporan', 'finish')->where('hasil_klarifikasi', 'FAKTA');
    }
    public function scopeKlarifikasisPublished($query) {
        $query->where('status_laporan', 'PUBLISH')->where('is_active', 'ACTIVE')->where('step_laporan', 'finish')->where('hasil_klarifikasi', 'KLARIFIKASI');
    }

    public function scopeLaporanToday(Builder $query) {
        $query->where('tgl_laporan', date('Y-m-d'));
    }

    /**
     * Step 1
     * @param mixed $query
     * @return void
     */
    public function scopeInputLaporan($query) {
        $query->where('step_laporan', 'input-laporan');
    }

    /**
     * Step 2
     * @param mixed $query
     * @return void
     */
    public function scopeInputPenjelasan($query) {
        $query->where('step_laporan', 'input-pencarian-fakta');
    }

    /**
     * Step 3
     * @param mixed $query
     * @return void
     */
    public function scopeInputKesimpulan($query) {
        $query->where('step_laporan', 'input-jawaban-laporan');
    }

    /**
     * Step 4
     * @param mixed $query
     * @return void
     */
    public function scopeInputMateriKonten($query) {
        $query->where('step_laporan', 'input-draft-materi')->where('status_laporan', 'DRAFT')->orderBy('no_laporan', 'DESC');
    }

    /**
     * Step 5.A
     * Verifikasi Submit Editor
     * @param mixed $query
     * @return void
     */
    public function scopeSubmitEditor($query) {
        $query->where('step_laporan', 'input-draft-materi')->where('status_laporan', 'DIKIRIM_EDITOR')->orderBy('no_laporan', 'DESC');
    }

    /**
     * Step 5.B
     * Verifikasi Submit Editor
     * @param mixed $query
     * @return void
     */
    public function scopeSubmitStaff($query) {
        $query->where('step_laporan', 'input-draft-materi')->where('status_laporan', 'DIKIRIM_STAFF');
    }

    /**
     * Step 5.C
     * Verifikasi Submit Staff
     * @param mixed $query
     * @return void
     */
    public function scopeSubmitKasie($query) {
        $query->where('step_laporan', 'input-draft-materi')->where('status_laporan', 'DIKIRIM_KASI');
    }

    /**
     * Step 6
     * Verifikasi Design Hoaks
     * @param mixed $query
     * @return void
     */
    public function scopeInputDesignHoaks($query) {
        $query->where('step_laporan', 'input-design-template')->whereIn('status_laporan', ['DIKIRIM_DESIGNER', 'SELESAI_DESIGN'])->where('hasil_klarifikasi', 'HOAKS')->orderBy('no_laporan', 'DESC');
    }

    public function scopeInputDesignFakta($query) {
        $query->where('step_laporan', 'input-design-template')->whereIn('status_laporan', ['DIKIRIM_DESIGNER', 'SELESAI_DESIGN'])->where('hasil_klarifikasi', 'FAKTA')->orderBy('no_laporan', 'DESC');
    }

    public function scopeInputDesignKlarifikasi($query) {
        $query->where('step_laporan', 'input-design-template')->whereIn('status_laporan', ['DIKIRIM_DESIGNER', 'SELESAI_DESIGN'])->where('hasil_klarifikasi', 'KLARIFIKASI')->orderBy('no_laporan', 'DESC');
    }

    // Step 6 (Mixing Hoaks, Fakta, Klarifikasi & Opini)
    public function scopeVerifikasiAkhirKasie($query) {
        $query->where('step_laporan', 'input-design-template')
            ->where('status_laporan', 'DITERIMA_KASI_AKHIR')
            ->whereIn('hasil_klarifikasi', ['FAKTA', 'HOAKS', 'KLARIFIKASI', 'OPINI']);
    }


    /**
     * Step 7
     * Verifikasi Design
     * @param mixed $query
     * @return void
     */
    public function scopeVerifikasiDesign($query) {
        $query->where('step_laporan', 'input-design-template')->where('status_laporan', 'DITERIMA_KASI_AKHIR');
    }

    public function getDiffForHumansAttribute()
    {
        return Carbon::parse($this->tgl_laporan)->diffForHumans();
    }

    public function getDateHumansAttribute() {
        return date_humans($this->tgl_laporan);
    }

    public function getJudulEllipsisAttribute() {
        return Str::limit($this->judul_laporan, 50, '...');
    }

    public function getIsiLaporanEllipsisAttribute() {
        return Str::limit(strip_tags($this->isi_laporan), 50, '...');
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

    // Design Template
    public function mediaTemplate(): MorphMany {
        return $this->morphMany(
            Media::class,
            'mediaable',
            'mediaable_type',
            'mediaable_id',
            'no_laporan' // Local key di tabel 'laporan_hoaks'
        )->where('path', 'design-template-hoaks-image');
    }

    /**
     * Get the JawabanKlarifikasi associated with the LaporanHoaks
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function JawabanKlarifikasi(): HasOne
    {
        return $this->hasOne(JawabanKlarifikasi::class, 'no_laporan');
    }

    /**
     * Get the MateriKonten associated with the LaporanHoaks
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function MateriKonten(): HasOne
    {
        return $this->hasOne(MateriKonten::class, 'no_laporan');
    }

    /**
     * Get the Verification associated with the LaporanHoaks
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function Verification(): HasOne
    {
        return $this->hasOne(Verifications::class, 'no_laporan');
    }

    /**
     * Get the user that owns the LaporanHoaks
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic');
    }

    /**
     * Get the DesignTemplate associated with the LaporanHoaks
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function DesignTemplate(): HasOne
    {
        return $this->hasOne(DesignTemplateLaporan::class, 'no_laporan');
    }

    public function getMediaDesignTemplateAttribute()
    {
        if ($this->DesignTemplate) {
            // Prefer ordered media (uses config->urutan if present)
            if (method_exists($this->DesignTemplate, 'mediaTemplateOrdered')) {
                return $this->DesignTemplate->mediaTemplateOrdered();
            }
            return $this->DesignTemplate->mediaTemplate;
        }

        return collect();
    }

    public function getMediaStoryInstagramAttribute()
    {
        if ($this->DesignTemplate) {
            return $this->DesignTemplate->mediaStoryInstagram;
        }

        return collect();
    }

    public function getmediaThumbnailTwitterAttribute()
    {
        if ($this->DesignTemplate) {
            return $this->DesignTemplate->mediaThumbnailTwitter;
        }

        return collect();
    }
}
