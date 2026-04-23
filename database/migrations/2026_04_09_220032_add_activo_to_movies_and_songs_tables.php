<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->boolean('activo')->default(true)->after('id_generos');

        });

        Schema::table('songs', function (Blueprint $table) {
            $table->boolean('activo')->default(true)->after('id_generos');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn('activo');
        });

        Schema::table('songs', function (Blueprint $table) {
            $table->dropColumn('activo');
        });
    }
};
