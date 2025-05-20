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
        Schema::create('member_activity', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulidMorphs('subject');
            $table->string('action');
            $table->ulid('actor_id');
            $table->string('actor_type');
            $table->text('context')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_activity');
    }
};
