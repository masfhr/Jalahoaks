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
        Schema::create('m_hasil_klarifikasi_subs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('m_hasil_klarifikasi_id');
            $table->foreign('m_hasil_klarifikasi_id')->references('id')->on('m_hasil_klarifikasis')->onDelete('cascade');
            $table->string('nama_hasil_klarifikasi_sub');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_hasil_klarifikasi_subs');
    }
};
