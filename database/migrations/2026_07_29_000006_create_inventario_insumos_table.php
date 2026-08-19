<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario_insumos', function (Blueprint $table) {
            $table->increments('id_inventario');
            $table->unsignedInteger('id_insumo');
            $table->integer('cantidad_actual')->default(0);
            $table->dateTime('fecha_actualizacion')->nullable()->useCurrent();

            $table->foreign('id_insumo')
                ->references('id_insumo')->on('insumos')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventario_insumos');
    }
};
