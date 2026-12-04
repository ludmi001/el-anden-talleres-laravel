<?php

namespace Database\Seeders;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Taller::orderBy('id')->get() as $indice => $taller) {
            $cantidad = match ($indice) {
                0 => $taller->cupo,
                1 => 0,
                default => 4,
            };

            Inscripcion::factory()->for($taller)->count($cantidad)->create(function (): array {
                $fecha = fake()->dateTimeBetween('-2 weeks');

                return ['created_at' => $fecha, 'updated_at' => $fecha];
            });
        }
    }
}
