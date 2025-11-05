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
        Schema::create('log_persetujuans', function (Blueprint $table) {
            $table->uuid();
            $table->unsignedInteger('no_laporan');
            $table->enum('level_persetujuan', ['EDITOR', 'STAFF', 'KASI_AWAL', 'KASI_AKHIR']);
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->enum('status_persetujuan', ['DISETUJUI', 'DITOLAK', 'REVISI']);
            $table->string('catatan')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_persetujuans');
    }
};
