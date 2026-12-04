<?php

namespace Database\Factories;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Eloquent\Factories\Factory;

class TallerFactory extends Factory
{
    public function definition(): array
    {
        $dia = fake()->randomElement(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']);
        $indices = ['Lunes' => 1, 'Martes' => 2, 'Miércoles' => 3, 'Jueves' => 4, 'Viernes' => 5, 'Sábado' => 6];
        $fecha = now()->addWeeks(2)->startOfWeek()->addDays($indices[$dia] - 1);

        return [
            'docente_id' => Docente::factory(),
            'nombre' => 'Taller de '.fake()->randomElement(['canto', 'guitarra', 'percusión', 'piano', 'ensamble']),
            'descripcion' => 'Practicá técnica y prepará un repertorio para tocar en grupo.',
            'categoria' => fake()->randomElement(Taller::CATEGORIAS),
            'dia_semana' => $dia,
            'hora_inicio' => fake()->randomElement(['16:00', '17:00', '18:00', '19:00']),
            'duracion_minutos' => fake()->randomElement([60, 90, 120]),
            'cupo' => fake()->numberBetween(5, 30),
            'precio' => fake()->randomElement([12000, 15000, 18000, 22000]),
            'fecha_inicio' => $fecha->toDateString(),
        ];
    }
}
