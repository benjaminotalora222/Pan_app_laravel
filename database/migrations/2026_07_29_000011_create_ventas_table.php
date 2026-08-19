<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->increments('id_venta');
            $table->dateTime('fecha')->nullable()->useCurrent();
            $table->decimal('total', 10, 2)->nullable();
            $table->foreignId('id_usuario')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();
            $table->unsignedInteger('id_metodo_pago')->nullable();
            $table->string('estado', 20)->nullable();

            $table->foreign('id_metodo_pago')
                ->references('id_metodo_pago')->on('metodos_pago')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
