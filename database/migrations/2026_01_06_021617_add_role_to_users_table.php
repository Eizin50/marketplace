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
        Schema::table('users', function (Blueprint $table) {
            // Añadimos la columna 'role' después del email
            // El valor 'vendor' es para los vendedores
            // Usaremos 'superadmin' para tu cuenta maestra
            $table->string('role')->default('vendor')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Si revertimos la migración, eliminamos la columna
            $table->dropColumn('role');
        });
    }
};