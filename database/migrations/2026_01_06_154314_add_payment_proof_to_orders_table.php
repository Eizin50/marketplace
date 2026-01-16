<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('orders', function (Blueprint $table) {
        // Para guardar la ruta del archivo del comprobante más adelante
        $table->string('payment_proof')->nullable()->after('status');
        // Para saber cuándo se envió el comprobante
        $table->timestamp('proof_submitted_at')->nullable()->after('payment_proof');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
