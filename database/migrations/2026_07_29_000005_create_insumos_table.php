    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insumos', function (Blueprint $table) {
            $table->increments('id_insumo');
            $table->string('nombre', 100);
            $table->string('descripcion', 150)->nullable();
            $table->string('unidad_medida', 50)->nullable();
            $table->unsignedInteger('id_proveedor')->nullable();

            $table->foreign('id_proveedor')
                ->references('id_proveedor')->on('proveedores')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insumos');
    }
};
