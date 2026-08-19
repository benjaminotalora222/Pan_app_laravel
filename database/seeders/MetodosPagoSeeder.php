<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodosPagoSeeder extends Seeder
{
    public function run(): void
    {
        $metodos = ['Efectivo', 'Nequi', 'Daviplata', 'Tarjeta'];

        foreach ($metodos as $nombre) {
            DB::table('metodos_pago')->insertOrIgnore(['nombre' => $nombre]);
        }
    }
}
