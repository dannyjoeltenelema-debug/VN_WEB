<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Páginas informativas del sitio público (contenido estático, sin base de datos).
 */
class PaginaController extends Controller
{
    public function nosotros(): View
    {
        return view('publico.nosotros.index');
    }

    public function exploradores(): View
    {
        return view('publico.exploradores.index');
    }

    public function sucursales(): View
    {
        return view('publico.sucursales.index');
    }

    public function admisiones(): View
    {
        return view('publico.admisiones.index');
    }

    public function ofertaAcademica(): View
    {
        return view('publico.oferta-academica.index');
    }

    /**
     * Página de un nivel educativo. La ruta solo acepta las claves de config/oferta_academica.php.
     */
    public function nivel(string $nivel): View
    {
        $niveles = config('oferta_academica.niveles');

        abort_unless(array_key_exists($nivel, $niveles), 404);

        return view('publico.oferta-academica.nivel', [
            'slug' => $nivel,
            'nivel' => $niveles[$nivel],
            'otrosNiveles' => array_diff_key($niveles, [$nivel => true]),
        ]);
    }

    public function contacto(): View
    {
        return view('publico.contacto.index');
    }
}
