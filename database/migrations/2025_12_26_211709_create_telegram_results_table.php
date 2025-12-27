<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('telegram_results', function (Blueprint $table) {
            $table->id();
            $table->string('query'); // Terme de recherche
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('link')->nullable();
            $table->string('source');
            $table->string('quality')->default('UNKNOWN');
            $table->string('language')->default('multi');
            $table->string('telegram_message_id')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();

            $table->index(['query', 'source']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('telegram_results');
    }
};
