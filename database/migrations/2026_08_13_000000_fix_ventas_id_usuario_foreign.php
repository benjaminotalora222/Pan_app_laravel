<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // Eliminar la FK antigua que apunta a 'usuarios'
            $table->dropForeign(['id_usuario']);

            // Cambiar columna para que acepte bigint (igual que users.id)
            $table->unsignedBigInteger('id_usuario')->nullable()->change();

            // Nueva FK apuntando a 'users'
            $table->foreign('id_usuario')
                ->references('id')->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropForeign(['id_usuario']);
            $table->unsignedBigInteger('id_usuario')->nullable()->change();
            $table->foreign('id_usuario')
                ->references('id_usuario')->on('usuarios')
                ->nullOnDelete();
        });
    }
};
