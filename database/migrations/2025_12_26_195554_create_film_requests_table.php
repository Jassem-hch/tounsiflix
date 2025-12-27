<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('film_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->text('description');
            $table->enum('type', ['description', 'scene', 'actor', 'mood'])->default('description');
            $table->enum('status', ['open', 'solved', 'pending'])->default('open');
            $table->foreignId('solved_film_id')->nullable()->constrained('movies')->onDelete('set null');
            $table->foreignId('solved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->json('community_answers')->nullable();
            $table->string('telegram_message_id')->nullable();
            $table->integer('view_count')->default(0);
            $table->integer('response_count')->default(0);
            $table->timestamp('solved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('film_requests');
    }
};
