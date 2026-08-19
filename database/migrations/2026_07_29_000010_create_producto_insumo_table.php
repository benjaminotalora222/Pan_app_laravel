<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_insumo', function (Blueprint $table) {
            $table->unsignedInteger('id_producto');
            $table->unsignedInteger('id_insumo');
            $table->decimal('cantidad_usada', 10, 2);

            $table->primary(['id_producto', 'id_insumo']);

            $table->foreign('id_producto')
                ->references('id_producto')->on('productos')
                ->cascadeOnDelete();

            $table->foreign('id_insumo')
                ->references('id_insumo')->on('insumos')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_insumo');
    }
};
