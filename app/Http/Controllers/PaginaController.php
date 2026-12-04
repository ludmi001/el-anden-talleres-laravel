<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaginaController extends Controller
{
    public function inicio()
    {
        $talleresDestacados = Taller::query()
            ->whereIn('nombre', ['Guitarra inicial', 'Teclado inicial'])
            ->orderBy('id')
            ->get(['id', 'nombre'])
            ->groupBy('nombre');

        return view('paginas.inicio', compact('talleresDestacados'));
    }

    public function contacto()
    {
        return view('paginas.contacto');
    }

    public function talleres(Request $request)
    {
        $categoria = $request->string('categoria')->toString();
        $nombre = $request->string('nombre')->trim()->toString();
        $patron = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $nombre).'%';
        $categorias = Taller::query()->select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');
        $talleres = Taller::with('docente')->withCount('inscripciones')
            ->when($categoria !== '', fn ($consulta) => $consulta->where('categoria', $categoria))
            ->when($nombre !== '', fn ($consulta) => $consulta->whereRaw("nombre LIKE ? ESCAPE '!'", [$patron]))
            ->orderBy('nombre')->get();

        $fotosCategorias = config('centro.fotos_talleres');
        $fotosTalleres = config('centro.fotos_por_taller');

        return view('paginas.talleres', compact('talleres', 'categorias', 'categoria', 'nombre', 'fotosCategorias', 'fotosTalleres'));
    }

    public function foto(Taller $taller): StreamedResponse
    {
        $disco = Storage::disk('local');
        abort_unless($taller->foto_path && $disco->exists($taller->foto_path), 404);

        return $disco->response($taller->foto_path, null, ['X-Content-Type-Options' => 'nosniff']);
    }

    public function detalle(Taller $taller)
    {
        $taller->load('docente')->loadCount('inscripciones');

        return view('paginas.detalle', compact('taller'));
    }
}
