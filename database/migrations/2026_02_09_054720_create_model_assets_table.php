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
        Schema::create('model_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organ_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_type')->default('glb'); // e.g., glb, gltf, obj
            $table->json('metadata')->nullable(); // For future use: file size, vert count
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_assets');
    }
};
