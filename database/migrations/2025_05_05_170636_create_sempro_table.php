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
            $table->boolean('status')->default(true);
            $table->string('brosur',2083)->nullable();
            $table->string('sertifikat_sempro',2083)->nullable();
            $table->integer('kouta')->default(0);
            $table->boolean('kunci_sempro')->default(false);
            $table->boolean('cetak_sertifikat')->default(false);
            $table->boolean('absensi')->default(false);
            $table->boolean('absensi_manual')->default(false);
            $table->dateTime('absensi_open_at')->nullable();
            $table->dateTime('absensi_close_at')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('kontak')->nullable();
            $table->string('narahubung')->nullable();
            $table->text('rekening')->nullable();
            $table->unsignedInteger('member')->nullable();
            $table->unsignedInteger('non_member')->nullable();
            $table->string('url_grup_wa')->nullable();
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
