<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('allows_pickup')->default(true); // Retiro en persona
            $table->boolean('allows_local_delivery')->default(false); // Motorizado
            $table->boolean('allows_national_shipping')->default(false); // Encomiendas
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            //
        });
    }
};
