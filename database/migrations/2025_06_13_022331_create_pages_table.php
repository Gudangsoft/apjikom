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
        Schema::create('pages', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('asosiasi_id');
            $table->string('title');
            $table->string('slug');
            $table->text('deskripsi')->nullable();
            $table->boolean('published')->default(false);
            $table->timestamps();

            $table->unique(['asosiasi_id','slug'],'unique_slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
