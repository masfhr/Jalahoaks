<?php
namespace App\Services;

use App\Contracts\Services\DesignTemplateServiceInterface;
use App\Models\LaporanHoaks;
use App\Repository\DesignTemplateLaporan\DesignTemplateLaporanRepository;
use App\Repository\LaporanHoaks\LaporanHoaksRepository;
use App\Services\MinioService;
use App\Repository\Medias\MediaRepository;

class DesignTemplateService implements DesignTemplateServiceInterface
{
    protected $laporanHoaksRepository, $designTemplateLaporanRepository, $minioService, $mediaRepository, $design_template;
    protected const PATH_IMAGE = [
        'design_template' => 'design-template-hoaks-image',
        'design_instagram' => 'design-instagram-hoaks-image',
        'design_twitter' => 'design-twitter-hoaks-image'
    ];
    protected const TYPE_IMAGE = 'image/png';
    protected const MODULE = 'App\Models\DesignTemplateLaporan';
    public function __construct(
        LaporanHoaksRepository $laporanHoaksRepository,
        DesignTemplateLaporanRepository $designTemplateLaporanRepository,
        MinioService $minioService,
        MediaRepository $mediaRepository
    ) {
        $this->laporanHoaksRepository = $laporanHoaksRepository;
        $this->designTemplateLaporanRepository = $designTemplateLaporanRepository;
        $this->minioService = $minioService;
        $this->mediaRepository = $mediaRepository;
    }

    public function createTemplate(array $data, $files = null) {

        return \DB::transaction(function () use ($data, $files) {

            $design_template = $this->designTemplateLaporanRepository->find($data['no_laporan'])->load(['LaporanHoak']);

            // Upload Design Template
            if ($files['file']) {
                $uploadFiles = $this->minioService->multiUpload(
                    'design_template_hoaks_image',
                    $files['file'],
                    'design_template-'.$design_template->LaporanHoak->judul_laporan
                );

                // 3. Loop hasil upload dan simpan db ke tabel media
                $mediaToInsert = $this->loopDataMediaFile($uploadFiles, $design_template, 'design_template');

                $config = $design_template->config;
                $config->caption_instagram = $mediaToInsert[0]['filename'];
                $design_template->config = $config;
                $design_template->save();
                // 4. create data ke table media
                if (!empty($mediaToInsert)) {
                    $this->mediaRepository->createBatch($mediaToInsert);
                }

            }

            return $design_template;
        });
    }

    public function updateTemplate(array $data, $files = null) {

    }
    public function killTemplate($id) {

    }

    public function createStoryInstagram(array $data, $files = null) {
        return \DB::transaction(function () use ($data, $files) {

            $design_template = $this->designTemplateLaporanRepository->find($data['no_laporan'])->load(['LaporanHoak']);

            if ($files) {
                $uploadFiles = $this->minioService->upload(
                    'design_instagram_hoaks_image',
                    $files,
                    'story_instagram-'.\Str::slug($design_template->LaporanHoak->judul_laporan)
                );

                // 3. Loop hasil upload dan simpan db ke tabel media
                $mediaToInsert = [
                    'id' => \Str::uuid(),
                    'mediaable_type' => $design_template->getMorphClass(),
                    'mediaable_id' => $design_template->no_laporan,
                    'path' => $this::PATH_IMAGE['design_instagram'],
                    'filename' => $uploadFiles['filename'],
                    'module' => $this::MODULE,
                    'type' => $this::TYPE_IMAGE,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $config = $design_template->config;
                $config->story_instagram = $mediaToInsert['filename'];
                $design_template->config = $config;
                $design_template->save();

                $this->mediaRepository->create($mediaToInsert);

            }
            return $design_template;
        });
    }
    public function updateStoryInstagram(array $data, $files = null) {

    }
    public function killStoryInstagram($id) {

    }

    public function createThumbnailTwitter(array $data, $files = null) {

        return \DB::transaction(function () use ($data, $files) {

            $design_template = $this->designTemplateLaporanRepository->find($data['no_laporan'])->load(['LaporanHoak']);

            // Upload Twitter
            if ($files) {
                $uploadFiles = $this->minioService->upload(
                    'design_twitter_hoaks_image',
                    $files,
                    'story_twitter-'.\Str::slug($design_template->LaporanHoak->judul_laporan)
                );

                $mediaToInsert = [
                    'id' => \Str::uuid(),
                    'mediaable_type' => $design_template->getMorphClass(),
                    'mediaable_id' => $design_template->no_laporan,
                    'path' => $this::PATH_IMAGE['design_twitter'],
                    'module' => $this::MODULE,
                    'filename' => $uploadFiles['filename'],
                    'type' => $this::TYPE_IMAGE,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $config = $design_template->config;
                $config->thumbnail = $mediaToInsert['filename'];
                $design_template->config = $config;
                $design_template->save();

                $this->mediaRepository->create($mediaToInsert);
            }
            return $design_template;
        });
    }
    public function updateThumbnailTwitter(array $data, $files = null) {

    }
    public function killThumbnailTwitter($id) {

    }

    public function markDesignAsDone($no_laporan) {
        $data = LaporanHoaks::whereNoLaporan($no_laporan)
                ->whereStatusLaporan('DIKIRIM_DESIGNER')
                ->firstOrFail();
        $data->load(['DesignTemplate']);
        try {
            if (
                $data->DesignTemplate->config->caption_instagram != null &&
                $data->DesignTemplate->config->thumbnail != null &&
                $data->DesignTemplate->config->story_instagram != null) {
                \DB::beginTransaction();
                $data->status_laporan = 'SELESAI_DESIGN';
                $data->save();
                \DB::commit();
            }else{
                throw new \Exception('Template design tidak lengkap. Pastikan caption, thumbnail, dan story sudah ada.');
            }
            return array('status' => true);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return array('status' => false, 'message' => 'Laporan tidak ditemukan!');
        } catch (\Throwable $th) {
            \DB::rollBack();
            return array('status' => false, 'message' => $th->getMessage());
        }
    }

    private function loopDataMediaFile($data, $design_template, $path) {
        $mediaToInsert = [];
        $now = now();

        foreach ($data['data'] as $upload) {
            $mediaToInsert[] = [
                'id' => \Str::uuid(),

                // Gunakan getMorphClass() dari objek yang baru dibuat.
                // Ini akan mengambil 'design_templates' (jika ada di MorphMap) atau 'App\Models\LaporanHoaks'.
                'mediaable_type' => $design_template->getMorphClass(),

                // Gunakan no_laporan untuk mengambil nilai primary key secara dinamis.
                // Dalam kasus ini, akan mengambil nilai dari `$laporanHoaks->no_laporan`.
                'mediaable_id' => $design_template->no_laporan,

                'path' => $this::PATH_IMAGE[$path],
                'filename' => $upload['filename'],
                'module' => $this::MODULE,
                'type' => $this::TYPE_IMAGE,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        return $mediaToInsert;
    }
}
