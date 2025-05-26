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
        Schema::create('sempro', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('kode')->unique()->index()->nullable();
            $table->text('judul');
            $table->foreignUlid('asosiasi_id');
            $table->integer('jenis');
            $table->date('tgl_buka');
            $table->date('tgl_selesai');
            $table->string('brosur',2083)->nullable();
            $table->string('sertifikat_sempro',2083)->nullable();
            $table->string('lokasi')->nullable();
            $table->string('kontak')->nullable();
            $table->string('narahubung')->nullable();
            $table->string('rekening')->nullable();
            $table->unsignedInteger('pemakalah_dosen')->nullable();
            $table->unsignedInteger('pemakalah_mahasiswa')->nullable();
            $table->unsignedInteger('pemakalah_umum')->nullable();
            $table->unsignedInteger('peserta')->nullable();
            $table->string('url_panduan')->nullable();
            $table->string('url_template')->nullable();
            $table->string('url_grup_wa')->nullable();
            $table->string('url_terbit_jurnal')->nullable();
            $table->text('deskripsi')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sempro');
    }
};
