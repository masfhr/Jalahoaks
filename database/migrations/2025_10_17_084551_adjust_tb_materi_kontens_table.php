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
        Schema::table('tb_materi_kontens', function (Blueprint $table) {
            $table->text('section_a_url_sumber')->after('section_a_url_gambar')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_materi_kontens', function (Blueprint $table) {
            $table->dropColumn('section_a_url_sumber');
        });
    }
};
