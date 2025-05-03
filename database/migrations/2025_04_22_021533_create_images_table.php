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
        Schema::create('images', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('upload_by');
            $table->string('filename')->nullable();
            $table->string('category')->nullable();
            $table->text('path');
            $table->ulidMorphs('imageable');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['imageable_id','imageable_type','filename'],'unique_filename');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
