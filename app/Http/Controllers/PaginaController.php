<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('paginas.inicio');
    }

    public function contacto()
    {
        return view('paginas.contacto');
    }

    public function talleres(Request $request)
    {
        $categoria = $request->string('categoria')->toString();
        $categorias = Taller::query()->select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');
        $talleres = Taller::with('docente')->withCount('inscripciones')
            ->when($categoria !== '', fn ($consulta) => $consulta->where('categoria', $categoria))
            ->orderBy('nombre')->get();

        return view('paginas.talleres', compact('talleres', 'categorias', 'categoria'));
    }

    public function detalle(Taller $taller)
    {
        $taller->load('docente')->loadCount('inscripciones');

        return view('paginas.detalle', compact('taller'));
    }
}
