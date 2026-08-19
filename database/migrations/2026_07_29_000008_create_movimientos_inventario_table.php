<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->increments('id_movimiento');
            $table->unsignedInteger('id_insumo');
            $table->string('tipo', 20)->nullable()->comment('entrada | salida');
            $table->integer('cantidad')->nullable();
            $table->string('motivo', 50)->nullable();
            $table->dateTime('fecha')->nullable()->useCurrent();

            $table->foreign('id_insumo')
                ->references('id_insumo')->on('insumos')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
