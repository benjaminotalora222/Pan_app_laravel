<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Limpia la tabla antes de insertar
        DB::table('roles')->truncate();

        DB::table('roles')->insert([
            [
                'id'          => 1,
                'nombre'      => 'admin',
                'descripcion' => 'administrador',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id'          => 2,
                'nombre'      => 'cajero',
                'descripcion' => 'cajero',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
