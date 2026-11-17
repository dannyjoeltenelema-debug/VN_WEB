<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Agrega las cabeceras de seguridad definidas en docs/ESTANDARES.md a cada respuesta web.
 */
class CabecerasSeguridad
{
    /**
     * Orígenes permitidos por la Content-Security-Policy: solo el propio sitio y los CDN usados.
     *
     * @var array<string, list<string>>
     */
    private const POLITICA_CONTENIDO = [
        'default-src' => ["'self'"],
        'script-src' => ["'self'", 'https://cdn.jsdelivr.net'],
        'style-src' => ["'self'", 'https://cdn.jsdelivr.net', 'https://fonts.googleapis.com'],
        'font-src' => ["'self'", 'https://cdn.jsdelivr.net', 'https://fonts.gstatic.com'],
        'img-src' => ["'self'", 'data:'],
        'media-src' => ["'self'"],
        'connect-src' => ["'self'"],
        'object-src' => ["'none'"],
        'base-uri' => ["'self'"],
        'form-action' => ["'self'"],
        'frame-ancestors' => ["'none'"],
    ];

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        if (! $this->esPaginaDeErrorEnDepuracion($response)) {
            $response->headers->set('Content-Security-Policy', $this->politicaDeContenido());
        }

        return $response;
    }

    public function politicaDeContenido(): string
    {
        $directivas = [];

        foreach (self::POLITICA_CONTENIDO as $directiva => $origenes) {
            $directivas[] = $directiva.' '.implode(' ', $origenes);
        }

        return implode('; ', $directivas);
    }

    /**
     * La página de error de Laravel en modo depuración usa estilos y scripts en línea;
     * sin esta excepción se vería rota en desarrollo. En producción (APP_DEBUG=false) no aplica.
     */
    private function esPaginaDeErrorEnDepuracion(Response $response): bool
    {
        return config('app.debug') === true && $response->isServerError();
    }
}
