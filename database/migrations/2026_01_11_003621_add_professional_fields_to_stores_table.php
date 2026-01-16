<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Añadimos campos de validación a la tabla stores
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('is_active');
            $table->text('verification_notes')->nullable()->after('is_verified');
            $table->string('address')->nullable()->after('description');
        });

        // 2. Creamos tabla para las fotos del local (múltiples imágenes)
        Schema::create('store_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->string('path'); // Ruta de la imagen
            $table->string('type')->default('local'); // por si luego quieres otros tipos
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('store_images');
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['is_verified', 'verification_notes', 'address']);
        });
    }
};