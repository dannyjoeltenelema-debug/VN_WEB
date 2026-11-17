<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Collection;
use Tests\TestCase;

class CarruselAnunciosTest extends TestCase
{
    public function test_con_anuncios_dibuja_imagenes_con_alt_flechas_y_puntos(): void
    {
        $vista = $this->blade('<x-carrusel-anuncios :anuncios="$anuncios" />', [
            'anuncios' => $this->anunciosDeEjemplo(2),
        ]);

        $vista->assertSee('alt="Inicio de matrículas"', false);
        $vista->assertSee('href="https://vidanueva.test/matriculas"', false);
        $vista->assertSee('alt="Campamento de Exploradores"', false);
        $vista->assertSee('Anuncio anterior');
        $vista->assertSee('Anuncio siguiente');
        $vista->assertSee('Ir al anuncio 2');
        $this->assertSame(2, substr_count((string) $vista, 'data-bs-slide-to='));
    }

    public function test_con_un_solo_anuncio_no_muestra_controles(): void
    {
        $vista = $this->blade('<x-carrusel-anuncios :anuncios="$anuncios" />', [
            'anuncios' => $this->anunciosDeEjemplo(1),
        ]);

        $vista->assertSee('alt="Inicio de matrículas"', false);
        $vista->assertDontSee('Anuncio siguiente');
    }

    public function test_con_la_coleccion_vacia_no_dibuja_nada(): void
    {
        $vista = $this->blade('<x-carrusel-anuncios :anuncios="$anuncios" />', [
            'anuncios' => collect(),
        ]);

        $this->assertSame('', trim((string) $vista));
    }

    /**
     * @return Collection<int, object>
     */
    private function anunciosDeEjemplo(int $cantidad): Collection
    {
        return collect([
            (object) ['titulo' => 'Inicio de matrículas', 'imagen_url' => '/storage/anuncios/a.png', 'enlace_url' => 'https://vidanueva.test/matriculas'],
            (object) ['titulo' => 'Campamento de Exploradores', 'imagen_url' => '/storage/anuncios/b.png', 'enlace_url' => null],
        ])->take($cantidad);
    }
}
