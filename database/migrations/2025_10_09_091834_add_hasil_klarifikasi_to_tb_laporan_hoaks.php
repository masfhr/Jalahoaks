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
        Schema::table('tb_laporan_hoaks', function (Blueprint $table) {
            $table->enum('hasil_klarifikasi', ['not-defined', 'HOAKS', 'FAKTA', 'OPINI', 'KLARIFIKASI'])->default('not-defined');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_laporan_hoaks', function (Blueprint $table) {
            $table->dropColumn('hasil_klarifikasi');
        });
    }
};
