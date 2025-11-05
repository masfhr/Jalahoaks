<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_laporan_hoaks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('no_laporan');
            $table->string('judul_laporan', 100)->nullable(false);
            $table->text('isi_laporan')->nullable(false);
            $table->string('url', 100)->nullable(false);
            $table->string('nama_pelapor', 35)->nullable(false);
            $table->string('kontak_pelapor', 35)->nullable(false);
            $table->date('tgl_laporan')->default(date('Y-m-d'));

            $table->enum('step_laporan',
            ['input-laporan', 'input-pencarian-fakta', 'input-jawaban-laporan', 'input-draft-materi', 'input-design-template', 'finish']
            )->default('input-laporan');
            $table->enum('status_laporan',
            ['DRAFT', 'DIKIRIM_EDITOR', 'DIKIRIM_STAFF', 'DIKIRIM_KASI', 'DIKIRIM_DESIGNER', 'SELESAI_DESIGN', 'DITERIMA_KASI_AKHIR', 'PUBLISH']
            )->default('DRAFT');

            $table->unsignedBigInteger('pic');
            $table->foreign('pic')->references('id')->on('users')->onDelete('cascade');

            $table->enum('is_active', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->boolean('is_publish')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_laporan_hoaks');
    }
};
