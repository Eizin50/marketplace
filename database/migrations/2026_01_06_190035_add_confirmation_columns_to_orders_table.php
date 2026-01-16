<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Para la doble confirmación
            $table->timestamp('seller_confirmed_at')->nullable();
            $table->timestamp('customer_confirmed_at')->nullable();
            
            // Cambiamos el comportamiento de status si es necesario
            // (Asegúrate de que 'pending' sea el default)
            $table->string('status')->default('pending')->change();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['seller_confirmed_at', 'customer_confirmed_at']);
        });
    }
};
