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
        Schema::create('action_permission', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->boolean('grant')->default(true);
            $table->foreignUlid('group_permission_id');
            $table->foreignUlid('permission_type');
            $table->text('value');
            $table->timestamps();

            $table->unique(['group_permission_id','permission_type','grant'],'unique_permission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action_permission');
    }
};
