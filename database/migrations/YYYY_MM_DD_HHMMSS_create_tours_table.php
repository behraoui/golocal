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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->json('title'); // For multilingual support {en: 'Title', fr: 'Titre'}
            $table->json('description'); // For multilingual support
            $table->string('location');
            $table->decimal('price', 8, 2);
            $table->integer('duration_hours');
            $table->integer('max_participants');
            $table->string('main_image_path')->nullable();
            $table->json('gallery_image_paths')->nullable(); // Store paths to gallery images
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('guide_id')->nullable()->constrained('users')->onDelete('set null'); // A tour can be assigned to a guide (user)
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};