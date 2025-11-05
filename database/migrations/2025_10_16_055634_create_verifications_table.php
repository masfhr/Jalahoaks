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
        Schema::create('tb_verifications', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('no_laporan');
            $table->json('verified_editor')->nullable(true);
            $table->json('verified_staff')->nullable(true);
            $table->json('verified_kasie')->nullable(true);
            $table->json('verified_kasie_design')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_verifications');
    }
};
