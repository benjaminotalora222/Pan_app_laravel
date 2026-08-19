<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_venta', function (Blueprint $table) {
            $table->increments('id_detalle');
            $table->unsignedInteger('id_venta');
            $table->unsignedInteger('id_producto')->nullable();
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2)->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();

            $table->foreign('id_venta')
                ->references('id_venta')->on('ventas')
                ->cascadeOnDelete();

            $table->foreign('id_producto')
                ->references('id_producto')->on('productos')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_venta');
    }
};
