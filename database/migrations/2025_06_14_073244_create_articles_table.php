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
        Schema::create('articles', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('asosiasi_id');
            $table->foreignUlid('category_id')->nullable()
                    ->constrained('article_categories')
                    ->onDelete('set null');
            $table->string('thumbnail',2083)->nullable();
            $table->string('title');
            $table->string('slug');
            $table->ulidMorphs('author');
            $table->text('deskripsi')->nullable();
            $table->integer('status');
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
