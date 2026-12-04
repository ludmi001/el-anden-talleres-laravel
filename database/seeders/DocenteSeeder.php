<?php

namespace Database\Seeders;

use App\Models\Docente;
use Illuminate\Database\Seeder;

class DocenteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Cerámica', 'Fotografía', 'Guitarra', 'Teatro', 'Ilustración'] as $especialidad) {
            Docente::factory()->create(compact('especialidad'));
        }
    }
}
