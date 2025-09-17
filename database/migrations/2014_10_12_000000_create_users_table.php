<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('peliculas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('genero', 100);
            $table->year('anio');
            $table->string('portada', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('peliculas');
    }
};
