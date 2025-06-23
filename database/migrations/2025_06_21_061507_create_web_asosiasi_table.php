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
        Schema::create('web_asosiasi', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('asosiasi_id')->unique();
            $table->string('address')->nullable();
            $table->string('maps',1000)->nullable();
            $table->string('email_asosiasi')->nullable();
            $table->string('work_hour')->nullable();
            $table->json('socmed')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_asosiasi');
    }
};
