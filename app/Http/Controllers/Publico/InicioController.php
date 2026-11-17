<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class InicioController extends Controller
{
    /**
     * Página de inicio. Los anuncios vigentes del carrusel se cargarán desde la base en la Fase 4.
     */
    public function __invoke(): View
    {
        return view('publico.inicio.index', [
            'anuncios' => collect(),
        ]);
    }
}
