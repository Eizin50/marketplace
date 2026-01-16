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
        Schema::table('stores', function (Blueprint $table) {
            // Verificamos cada columna antes de crearla para evitar el error "Duplicate column"
            if (!Schema::hasColumn('stores', 'allows_pickup')) {
                $table->boolean('allows_pickup')->default(true);
            }
            if (!Schema::hasColumn('stores', 'allows_local_delivery')) {
                $table->boolean('allows_local_delivery')->default(false);
            }
            if (!Schema::hasColumn('stores', 'allows_national_shipping')) {
                $table->boolean('allows_national_shipping')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['allows_pickup', 'allows_local_delivery', 'allows_national_shipping']);
        });
    }
};
