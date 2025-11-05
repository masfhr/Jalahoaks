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
            $table->enum('sub_hasil_klarifikasi', [
                'not-defined',
                'FAKTA',
                'FABRICATED-CONTENT',
                'MANIPULATED-CONTENT',
                'IMPOSTER-CONTENT',
                'FALSE-CONTEXT',
                'MISLEADING-CONTENT',
                'FALSE-CONNECTION',
                'SATIRE-PARODI',
            ])->default('not-defined');
            $table->string('tematik')->default('not-defined');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_laporan_hoaks', function (Blueprint $table) {
            $table->dropColumn('sub_hasil_klarifikasi');
            $table->dropColumn('tematik');
        });
    }
};
