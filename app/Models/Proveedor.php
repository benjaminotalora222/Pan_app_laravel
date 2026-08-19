<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    public $timestamps = false;

    protected $table = 'proveedores';
    protected $primaryKey = 'id_proveedor';

    protected $fillable = [
        'nombre',
        'telefono',
        'correo',
        'direccion',
        'estado',
    ];

    public function insumos()
    {
        return $this->hasMany(Insumo::class, 'id_proveedor', 'id_proveedor');
    }

    public function getRouteKeyName(): string
    {
        return 'id_proveedor';
    }
}
