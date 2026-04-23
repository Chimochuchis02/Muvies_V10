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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_productos')->constrained('productos')->onDelete('cascade');
            $table->string('director');
            $table->foreignId('id_generos')->constrained('generos')->onDelete('cascade');
            $table->date('fecha_lanzamiento');
            $table->string('duracion');
            $table->string('video_demo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
