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
        Schema::create('logs_laporans', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('no_laporan');
            $table->string('step_laporan');
            $table->string('status_laporan');
            $table->integer('last_process');
            $table->string('message')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs_laporans');
    }
};
