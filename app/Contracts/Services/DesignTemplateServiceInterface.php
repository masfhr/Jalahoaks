<?php
namespace App\Contracts\Services;
interface DesignTemplateServiceInterface {
    public function createTemplate(array $data, $files = null);
    public function updateTemplate(array $data, $files = null);
    public function killTemplate($id);

    public function createStoryInstagram(array $data, $files = null);
    public function updateStoryInstagram(array $data, $files = null);
    public function killStoryInstagram($id);

    public function createThumbnailTwitter(array $data, $files = null);
    public function updateThumbnailTwitter(array $data, $files = null);
    public function killThumbnailTwitter($id);

    public function markDesignAsDone($no_laporan);
}

