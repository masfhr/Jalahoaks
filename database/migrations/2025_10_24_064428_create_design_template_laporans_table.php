<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Query\Expression;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_design_template_laporan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('no_laporan');
            $table->json('config')->comment('["caption_instagram": null, "thumbnail": null, "story_instagram": null]');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_design_template_laporan');
    }
};
