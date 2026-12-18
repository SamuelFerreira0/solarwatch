<?php

namespace Database\Seeders;

use App\Models\Edificio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador técnico',
            'email' => 'admin@solarwatch.test',
            'password' => 'password',
            'perfil' => 'administrador',
        ]);

        User::create([
            'name' => 'Responsável do pavilhão',
            'email' => 'responsavel@solarwatch.test',
            'password' => 'password',
            'perfil' => 'responsavel',
        ]);

        Edificio::create([
            'nome' => 'Pavilhão Municipal de Ribeira Alta',
            'potencia_kwp' => 15,
            'limite_producao_kw' => 1,
            'minutos_sem_dados' => 30,
        ]);

        Artisan::call('simular:historico', ['dias' => 45]);
    }
}
