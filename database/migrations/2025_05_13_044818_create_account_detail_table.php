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
        Schema::create('account_detail', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('kode')->unique()->index()->nullable();
            $table->string('alamat');
            $table->string('kontak');
            $table->string('bidang_ilmu');
            $table->string('referensi')->nullable();
            $table->string('url_sinta')->nullable();
            $table->string('nama_institusi')->nullable();
            $table->string('jenis_institusi')->nullable();
            $table->string('email_institusi')->nullable();
            $table->string('alamat_institusi')->nullable();
            $table->string('kota_institusi')->nullable();
            $table->string('negara_institusi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_detail');
    }
};
