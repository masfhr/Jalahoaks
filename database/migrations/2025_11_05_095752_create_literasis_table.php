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
        Schema::create('tb_literasis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('judul');
            $table->string('url');
            $table->enum('kategori', ['Artikel', 'Berita'])->default('Artikel');
            $table->longText('konten')->nullable(true);
            $table->enum('step',
            ['input-literasi', 'input-design-literasi', 'finish'])->default('input-literasi');
            $table->enum('status',
            ['DRAFT', 'DIKIRIM_STAFF', 'DIKIRIM_KASIE', 'DIKIRIM_KASIE_AKHIR'])->default('DRAFT');
            $table->boolean('is_published')->default(0);
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_literasis');
    }
};
