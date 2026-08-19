<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->increments('id_producto');
            $table->string('nombre', 100);
            $table->string('descripcion', 150)->nullable();
            $table->string('categoria', 50)->nullable();
            $table->decimal('precio', 10, 2);
            $table->string('unidad_medida', 50)->nullable();
            $table->string('imagen', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
