<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('streaming_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->nullable()->constrained('movies')->onDelete('cascade');
            $table->foreignId('tv_show_id')->nullable()->constrained('tv_shows')->onDelete('cascade');
            $table->string('platform'); // tubi, youtube, etc.
            $table->string('url');
            $table->string('type')->default('movie'); // movie, trailer, episode
            $table->string('quality')->nullable(); // HD, SD, 4K
            $table->boolean('is_free')->default(true);
            $table->string('language')->default('en');
            $table->text('metadata')->nullable(); // JSON des infos supplémentaires
            $table->timestamp('last_checked')->nullable();
            $table->timestamps();

            // Index pour les performances
            $table->index(['platform', 'is_free']);
            $table->index('last_checked');
        });
    }

    public function down()
    {
        Schema::dropIfExists('streaming_links');
    }
};
