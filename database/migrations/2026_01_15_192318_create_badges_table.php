<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Bronce, Plata, Oro, Diamante
            $table->string('image_path'); // Ruta de tu archivo PNG
            $table->integer('min_sales')->default(0); // Venta mínima para ganar esta medalla
            $table->integer('priority')->default(1); // Para saber cuál es superior
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};
