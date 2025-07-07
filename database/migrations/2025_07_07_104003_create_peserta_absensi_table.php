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
        Schema::create('peserta_absensi', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('sempro_id');
            $table->foreignUlid('account_id');
            $table->string('image',2083);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_absensi');
    }
};
