<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajouter la colonne username si elle n'existe pas
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique()->after('name');
            }

            // Ajouter la colonne avatar si elle n'existe pas
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('email');
            }

            // Ajouter la colonne is_admin si elle n'existe pas
            if (!Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('password');
            }

            // Ajouter la colonne favorite_genres si elle n'existe pas
            if (!Schema::hasColumn('users', 'favorite_genres')) {
                $table->text('favorite_genres')->nullable()->after('is_admin');
            }

            // Ajouter la colonne last_login_at si elle n'existe pas
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('favorite_genres');
            }

            // Ajouter la colonne timezone si elle n'existe pas
            if (!Schema::hasColumn('users', 'timezone')) {
                $table->string('timezone')->default('UTC')->after('last_login_at');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Inverser les changements si nécessaire
            $table->dropColumn(['username', 'avatar', 'is_admin', 'favorite_genres', 'last_login_at', 'timezone']);
        });
    }
};
