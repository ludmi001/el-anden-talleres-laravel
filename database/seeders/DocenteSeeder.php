<?php

namespace Database\Seeders;

use App\Models\Docente;
use Illuminate\Database\Seeder;

class DocenteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Guitarra', 'Canto', 'Percusión', 'Piano', 'Ensamble'] as $especialidad) {
            Docente::factory()->create(compact('especialidad'));
        }
    }
}
