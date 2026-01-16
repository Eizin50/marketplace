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
    Schema::create('cart_items', function (Blueprint $table) {
        $table->id();
        // El usuario que está comprando
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        // El producto que desea comprar
        $table->foreignId('product_id')->constrained()->onDelete('cascade');
        // Cantidad de ese producto
        $table->integer('quantity')->default(1);
        $table->timestamps();

        // Esta regla evita duplicados: Un usuario solo puede tener una vez 
        // cada producto en su carrito (luego solo editaremos la cantidad)
        $table->unique(['user_id', 'product_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
