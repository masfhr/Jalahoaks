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
        Schema::create('tb_draft_jawaban_klarifikasis', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('no_laporan');
            $table->longText('penjelasan')->nullable(true);
            $table->longText('kesimpulan')->nullable(true);
            $table->json('link_jawaban')->nullable(true);
            $table->integer('dilihat')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_draft_jawaban_klarifikasis');
    }
};
