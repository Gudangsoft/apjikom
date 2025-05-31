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
        Schema::create('peserta', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('kode')->unique();
            $table->foreignUlid('account_id');
            $table->foreignUlid('sempro_id');
            $table->boolean('is_member');
            $table->unsignedInteger('amount');
            $table->date('payment_validate_at')->nullable();
            $table->date('payment_at')->nullable();
            $table->string('payment_document',2083)->nullable();
            $table->string('payment_detail')->nullable();
            $table->dateTime('absen_at')->nullable();
            $table->foreignUlid('approve_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
