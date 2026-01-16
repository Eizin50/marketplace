<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            // Documento de identidad (RIF o Cédula)
            $table->string('document_number')->nullable()->after('name');
            
            // Tipo de vendedor
            $table->enum('vendor_type', ['individual', 'business'])->default('individual')->after('document_number');
            
            // Sistema de Insignias y Confianza
            $table->string('badge_level')->default('none')->after('is_active');
            $table->integer('reputation_points')->default(0)->after('badge_level');

            // Aseguramos que existan estos por si el SQL falló antes
            if (!Schema::hasColumn('stores', 'banner')) {
                $table->string('banner')->nullable()->after('logo');
            }
            if (!Schema::hasColumn('stores', 'tax_id')) {
                $table->string('tax_id')->nullable()->after('document_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['document_number', 'vendor_type', 'badge_level', 'reputation_points']);
        });
    }
};