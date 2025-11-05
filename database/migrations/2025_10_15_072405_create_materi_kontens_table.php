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
        Schema::create('tb_materi_kontens', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('no_laporan');
            $table->text('section_a_kesimpulan')->nullable(true);
            $table->text('section_a_judul')->nullable(true);
            $table->text('section_a_penjelasan')->nullable(true);
            $table->text('section_a_url_gambar')->nullable(true);

            $table->text('section_b_judul')->nullable(true);
            $table->text('section_b_penjelasan')->nullable(true);
            $table->text('section_b_url_gambar')->nullable(true);
            $table->text('section_b_url_sumber')->nullable(true);

            $table->text('section_c_judul')->nullable(true);
            $table->text('section_c_penjelasan')->nullable(true);
            $table->text('section_c_url_gambar')->nullable(true);
            $table->text('section_c_url_sumber')->nullable(true);

            $table->text('section_d_judul')->nullable(true);
            $table->text('section_d_penjelasan')->nullable(true);
            $table->text('section_d_url_gambar')->nullable(true);
            $table->text('section_d_url_sumber')->nullable(true);

            $table->text('section_e_judul')->nullable(true);
            $table->text('section_e_penjelasan')->nullable(true);
            $table->text('section_e_url_gambar')->nullable(true);
            $table->text('section_e_url_sumber')->nullable(true);

            $table->longtext('section_caption')->nullable(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_materi_kontens');
    }
};
