<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insumo extends Model
{
    public $timestamps = false;

    protected $table = 'insumos';
    protected $primaryKey = 'id_insumo';

    protected $fillable = [
        'nombre',
        'descripcion',
        'unidad_medida',
        'id_proveedor',
    ];

    public function inventario()
    {
        return $this->hasOne(InventarioInsumo::class, 'id_insumo', 'id_insumo');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'id_insumo', 'id_insumo');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    public function getRouteKeyName(): string
    {
        return 'id_insumo';
    }
}
