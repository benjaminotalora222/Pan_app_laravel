<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioInsumo extends Model
{
    public $timestamps = false;

    protected $table = 'inventario_insumos';
    protected $primaryKey = 'id_inventario';

    protected $fillable = [
        'id_insumo',
        'cantidad_actual',
        'fecha_actualizacion',
    ];

    public function insumo()
    {
        return $this->belongsTo(Insumo::class, 'id_insumo', 'id_insumo');
    }
}
