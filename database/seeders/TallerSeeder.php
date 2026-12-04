<?php

namespace Database\Seeders;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Seeder;

class TallerSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = Docente::all()->keyBy('especialidad');
        $programa = [
            ['Guitarra inicial', 'Cuerdas', 'Guitarra', 'Aprendé tus primeros acordes y tocá canciones en grupo.'],
            ['Canto popular', 'Voz', 'Canto', 'Trabajá la respiración, la afinación y la interpretación con canciones que elijas.'],
            ['Percusión afrolatina', 'Percusión', 'Percusión', 'Practicá patrones de candombe, samba y otros ritmos en ensamble.'],
            ['Teclado inicial', 'Teclas', 'Piano', 'Empezá a tocar melodías y acompañamientos con las dos manos.'],
            ['Ensayo en banda', 'Ensamble', 'Ensamble', 'Prepará un repertorio con otras personas y organizá un ensayo de principio a fin.'],
            ['Guitarra y folclore', 'Cuerdas', 'Guitarra', 'Practicá rasguidos y acompañamientos de zamba y chacarera.'],
            ['Coro de barrio', 'Voz', 'Canto', 'Cantá a varias voces y prepará un repertorio para compartir en el centro.'],
            ['Batería desde cero', 'Percusión', 'Percusión', 'Aprendé a coordinar manos y pies con bases de rock y funk.'],
            ['Piano para acompañar', 'Teclas', 'Piano', 'Armá acompañamientos con acordes para tocar con otras personas.'],
            ['Ensamble de rock nacional', 'Ensamble', 'Ensamble', 'Tocá canciones del rock argentino y probá arreglos en grupo.'],
            ['Ukelele en grupo', 'Cuerdas', 'Guitarra', 'Aprendé acordes sencillos y acompañá canciones con distintos rasgueos.'],
            ['Interpretación vocal', 'Voz', 'Canto', 'Probá matices, fraseo y dinámica en una canción de tu repertorio.'],
            ['Percusión corporal', 'Percusión', 'Percusión', 'Armá ritmos en grupo usando palmas, pisadas y chasquidos.'],
            ['Piano e improvisación', 'Teclas', 'Piano', 'Improvisá sobre progresiones sencillas y practicá cómo acompañar.'],
            ['Ensamble de música popular', 'Ensamble', 'Ensamble', 'Combiná instrumentos y voces para armar versiones de canciones populares.'],
        ];

        foreach ($programa as $indice => [$nombre, $categoria, $especialidad, $descripcion]) {
            Taller::factory()->for($docentes[$especialidad])->create([
                'nombre' => $nombre,
                'categoria' => $categoria,
                'descripcion' => $descripcion,
                'cupo' => $indice === 0 ? 8 : fake()->numberBetween(10, 24),
            ]);
        }
    }
}
