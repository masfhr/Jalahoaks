<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_media', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->morphs('mediaable');
            $table->string('path')->nullable(false);
            $table->text('filename')->nullable(false);
            $table->string('module')->nullable(false);
            $table->string('type', 25)->default('image/png');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_media');
    }
};
