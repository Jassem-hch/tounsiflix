<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('url'); // URL principale de la vidéo
            $table->string('trailer_url')->nullable();
            $table->string('thumbnail')->nullable();
            $table->integer('duration')->default(0); // en minutes
            $table->enum('quality', ['SD', 'HD', 'Full HD', '4K'])->default('HD');
            $table->unsignedBigInteger('videoable_id');
            $table->string('videoable_type');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamp('last_played_at')->nullable();
            $table->timestamps();

            // Index pour les performances
            $table->index(['videoable_id', 'videoable_type']);
            $table->index('is_active');
            $table->index('views_count');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
