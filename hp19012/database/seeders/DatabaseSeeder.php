<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $departamentos = \App\Models\Departamento::factory(10)->create();
        $tiposCliente = \App\Models\TipoCliente::factory(4)->create();

        foreach($departamentos as $depto) {
            foreach($tiposCliente as $tipo) {
                \App\Models\Cliente::factory(3)->create([
                    'iddepartamento' => $depto->iddepartamento,
                    'idtipocliente' => $tipo->idtipocliente
                ]);
            }
        }
    }
}
