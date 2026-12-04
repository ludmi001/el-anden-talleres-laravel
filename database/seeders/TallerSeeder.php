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
            ['Cerámica de mano', 'Artes visuales', 'Cerámica', 'Modelá tus primeras piezas con técnicas de pellizco, rollo y plancha.'],
            ['Fotografía urbana', 'Artes visuales', 'Fotografía', 'Practicá encuadre y luz con una cámara o con el celular.'],
            ['Guitarra inicial', 'Música', 'Guitarra', 'Aprendé acordes, ritmos y canciones para tocar en grupo.'],
            ['Improvisación teatral', 'Artes escénicas', 'Teatro', 'Explorá la actuación a partir de juegos y escenas breves.'],
            ['Dibujo y color', 'Artes visuales', 'Ilustración', 'Trabajá con lápices de colores y armá una serie de ilustraciones.'],
            ['Esmaltado de piezas', 'Artes visuales', 'Cerámica', 'Prepará muestras de color y aplicá esmaltes sobre piezas cocidas.'],
            ['Retrato fotográfico', 'Artes visuales', 'Fotografía', 'Aprendé a iluminar y dirigir un retrato con luz natural.'],
            ['Guitarra y folclore', 'Música', 'Guitarra', 'Practicá rasguidos y acompañamientos de zamba y chacarera.'],
            ['Teatro de objetos', 'Artes escénicas', 'Teatro', 'Usá objetos cotidianos para contar historias en escena.'],
            ['Acuarela botánica', 'Artes visuales', 'Ilustración', 'Pintá hojas y flores a partir de la observación directa.'],
            ['Torno para principiantes', 'Artes visuales', 'Cerámica', 'Empezá a centrar arcilla y levantar formas sencillas en el torno.'],
            ['Foto documental', 'Artes visuales', 'Fotografía', 'Armá una historia corta en imágenes sobre un tema del barrio.'],
            ['Ensamble de cuerdas', 'Música', 'Guitarra', 'Tocá arreglos en grupo y practicá cómo acompañar a otras personas.'],
            ['Escenas breves', 'Artes escénicas', 'Teatro', 'Leé, ensayá y presentá una escena corta con el grupo.'],
            ['Fanzine ilustrado', 'Artes visuales', 'Ilustración', 'Diseñá, ilustrá y armá una publicación breve en papel.'],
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
