<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dungeons', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('grid_cols')->default(10);
            $table->unsignedTinyInteger('grid_rows')->default(8);
            $table->json('grid_state');
            $table->json('metadata')->nullable();
            $table->boolean('is_generated')->default(false);
            $table->string('seed', 64)->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dungeons');
    }
};
