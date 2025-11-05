<?php
namespace App\Traits;

trait HasMorphCascade {
    protected static function booted() {
        static::deleting(function ($model) {
            // Iterasi melalui semua relasi yang didefinisikan di properti $morphcascade
            foreach ($model->morphCascade as $relation) {
                $model->$relation()->delete();
            }
        });
    }
}
