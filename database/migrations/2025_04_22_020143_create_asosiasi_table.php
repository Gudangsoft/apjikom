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
        Schema::create('asosiasi', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('tipe_asosiasi_id');
            $table->string('kode');
            $table->string('nama');
            $table->string('pemilik');
            $table->string('kontak');
            $table->boolean('status')->default(true);
            $table->integer('keanggotaan')->default(12);
            $table->string('narahubung')->nullable();
            $table->string('website')->nullable();
            $table->string('logo',2083)->nullable();
            $table->string('kartu_anggota',2083)->nullable();
            $table->string('sertifikat_asosiasi',2083)->nullable();
            $table->string('sk_pengangkatan',2083)->nullable();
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
        Schema::dropIfExists('asosiasi');
    }
};
