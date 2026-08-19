<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cajero', function (Blueprint $table) {
            $table->id('id_cajero');
            $table->foreignId('id_usuario')
                ->nullable()
                ->unique()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();
            $table->string('turno', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cajero');
    }
};
