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
            $table->string('judul_laporan', 255)->change();
            $table->string('url', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_laporan_hoaks', function (Blueprint $table) {
            $table->string('judul_laporan', 100)->change();
            $table->string('url', 100)->change();
        });
    }
};
