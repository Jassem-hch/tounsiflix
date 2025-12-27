<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('movies', function (Blueprint $table) {
            // Ajouter les colonnes manquantes si elles n'existent pas
            if (!Schema::hasColumn('movies', 'tmdb_id')) {
                $table->integer('tmdb_id')->unique()->after('id');
            }

            if (!Schema::hasColumn('movies', 'title')) {
                $table->string('title')->after('tmdb_id');
            }

            if (!Schema::hasColumn('movies', 'original_title')) {
                $table->string('original_title')->after('title');
            }

            if (!Schema::hasColumn('movies', 'overview')) {
                $table->text('overview')->nullable()->after('original_title');
            }

            if (!Schema::hasColumn('movies', 'poster_path')) {
                $table->string('poster_path')->nullable()->after('overview');
            }

            if (!Schema::hasColumn('movies', 'backdrop_path')) {
                $table->string('backdrop_path')->nullable()->after('poster_path');
            }

            if (!Schema::hasColumn('movies', 'release_date')) {
                $table->date('release_date')->nullable()->after('backdrop_path');
            }

            if (!Schema::hasColumn('movies', 'vote_average')) {
                $table->decimal('vote_average', 3, 1)->default(0)->after('release_date');
            }

            if (!Schema::hasColumn('movies', 'vote_count')) {
                $table->integer('vote_count')->default(0)->after('vote_average');
            }

            if (!Schema::hasColumn('movies', 'popularity')) {
                $table->decimal('popularity', 10, 3)->default(0)->after('vote_count');
            }

            if (!Schema::hasColumn('movies', 'media_type')) {
                $table->string('media_type')->default('movie')->after('popularity');
            }

            if (!Schema::hasColumn('movies', 'genres')) {
                $table->json('genres')->nullable()->after('media_type');
            }

            if (!Schema::hasColumn('movies', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('genres');
            }

            if (!Schema::hasColumn('movies', 'is_trending')) {
                $table->boolean('is_trending')->default(false)->after('is_featured');
            }

            if (!Schema::hasColumn('movies', 'last_synced_at')) {
                $table->timestamp('last_synced_at')->nullable()->after('is_trending');
            }
        });
    }

    public function down()
    {
        Schema::table('movies', function (Blueprint $table) {
            // On ne supprime pas les colonnes pour éviter de perdre des données
        });
    }
};
